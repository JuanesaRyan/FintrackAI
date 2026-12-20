<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Services\AI\TransactionParser;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * End-to-end smoke test of every page and the main write flows.
 * Uses DatabaseTransactions (not RefreshDatabase) so it runs against the
 * configured database without wiping it.
 */
class AppFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function registerUser(): User
    {
        $this->post('/register', [
            'name' => 'Uji Alur',
            'email' => 'uji-'.uniqid().'@example.com',
            'password' => 'Rahasia#123',
            'password_confirmation' => 'Rahasia#123',
        ])->assertRedirect();

        $this->assertAuthenticated();

        return auth()->user();
    }

    public function test_guest_pages_render_and_private_pages_redirect(): void
    {
        foreach (['/', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['/dashboard', '/transactions', '/categories', '/budgets', '/goals', '/analytics', '/chat'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->post('/register', [
            'name' => 'Lemah', 'email' => 'lemah-'.uniqid().'@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_every_page_renders_for_a_new_user(): void
    {
        $this->registerUser();

        $this->get('/')->assertRedirect('/dashboard');
        foreach (['/dashboard', '/transactions', '/transactions/create', '/categories', '/budgets', '/goals', '/analytics', '/chat'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_login_and_logout(): void
    {
        $user = $this->registerUser();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors();
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'Rahasia#123'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_transaction_create_show_edit_search_delete(): void
    {
        $user = $this->registerUser();
        $category = Category::whereNull('user_id')->where('type', 'expense')->firstOrFail();

        $this->post('/transactions', [
            'description' => 'Kopi pagi', 'amount' => 25000, 'type' => 'expense',
            'category_id' => $category->id, 'transaction_date' => now()->toDateString(),
        ])->assertRedirect();

        $transaction = $user->transactions()->firstOrFail();
        $this->get("/transactions/{$transaction->id}")->assertOk()->assertSee('Kopi pagi');
        $this->get("/transactions/{$transaction->id}/edit")->assertOk();
        $this->get('/transactions?search=KOPI')->assertOk()->assertSee('Kopi pagi');
        $this->get('/dashboard')->assertOk()->assertSee('Kopi pagi');

        $this->put("/transactions/{$transaction->id}", [
            'description' => 'Kopi siang', 'amount' => 30000, 'type' => 'expense',
            'category_id' => $category->id, 'transaction_date' => now()->toDateString(),
        ])->assertRedirect();
        $this->assertSame('Kopi siang', $transaction->fresh()->description);

        $this->delete("/transactions/{$transaction->id}")->assertRedirect();
        $this->assertNull($transaction->fresh());
    }

    public function test_users_cannot_see_each_others_transactions(): void
    {
        $owner = $this->registerUser();
        $this->post('/transactions', [
            'description' => 'Rahasia', 'amount' => 1000, 'type' => 'income',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $transaction = $owner->transactions()->firstOrFail();

        $this->post('/logout');
        $this->registerUser();
        $this->get("/transactions/{$transaction->id}")->assertForbidden();
        $this->delete("/transactions/{$transaction->id}")->assertForbidden();
    }

    public function test_category_budget_and_goal(): void
    {
        $user = $this->registerUser();

        $this->post('/categories', ['name' => 'Hobi', 'type' => 'expense'])->assertRedirect();
        $category = Category::where('user_id', $user->id)->where('name', 'Hobi')->firstOrFail();
        $this->post('/categories', ['name' => 'Hobi', 'type' => 'expense'])->assertSessionHasErrors('name');

        $this->post('/budgets', [
            'name' => 'Jajan', 'amount' => 500000, 'period' => 'monthly',
            'category_id' => $category->id, 'start_date' => now()->toDateString(),
        ])->assertRedirect();
        $this->get('/budgets')->assertOk()->assertSee('Jajan');

        $this->post('/goals', ['name' => 'Laptop', 'target_amount' => 10000000, 'current_amount' => 2500000])->assertRedirect();
        $this->get('/goals')->assertOk()->assertSee('Laptop');

        $this->delete("/categories/{$category->id}")->assertRedirect();
        $this->assertNull($category->fresh());
    }

    public function test_chat_records_parsed_transaction(): void
    {
        $user = $this->registerUser();
        $this->mock(TransactionParser::class)->shouldReceive('parse')->andReturn([
            'transactions' => [[
                'description' => 'Makan siang', 'amount' => 35000, 'type' => 'expense',
                'transaction_date' => now()->toDateString(), 'category' => 'Makanan',
            ]],
        ]);

        $this->post('/chat', ['message' => 'makan siang 35rb'])->assertRedirect();

        $this->assertSame(1, $user->transactions()->where('description', 'Makan siang')->count());
        $this->get('/dashboard')->assertOk()->assertSee('makan siang 35rb');
    }

    public function test_chat_without_ai_key_fails_cleanly(): void
    {
        $this->registerUser();
        config(['services.ai.api_key' => null]);
        putenv('AI_API_KEY=');

        $this->post('/chat', ['message' => 'beli bensin 20rb'])->assertRedirect();
        $this->get('/dashboard')->assertOk();
    }

    public function test_invalid_dashboard_dates_fall_back_instead_of_500(): void
    {
        $this->registerUser();
        $this->get('/dashboard?from=abc&to=xyz')->assertOk();
        $this->get('/dashboard?from=2026-02-01&to=2026-01-01')->assertOk();
    }

    public function test_amounts_beyond_decimal_15_2_are_rejected(): void
    {
        $this->registerUser();
        $tooBig = '10000000000000';

        $this->post('/transactions', [
            'description' => 'Terlalu besar', 'amount' => $tooBig, 'type' => 'income',
            'transaction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('amount');
        $this->post('/budgets', [
            'name' => 'Besar', 'amount' => $tooBig, 'period' => 'monthly', 'start_date' => now()->toDateString(),
        ])->assertSessionHasErrors('amount');
        $this->post('/goals', ['name' => 'Besar', 'target_amount' => $tooBig, 'current_amount' => $tooBig])
            ->assertSessionHasErrors(['target_amount', 'current_amount']);

        $this->mock(TransactionParser::class)->shouldReceive('parse')->andReturn(['transactions' => [[
            'description' => 'AI besar', 'amount' => $tooBig, 'type' => 'expense', 'transaction_date' => now()->toDateString(),
        ]]]);
        $this->post('/chat', ['message' => 'beli pulau'])->assertRedirect()->assertSessionHas('error');
    }

    public function test_budget_shows_spending_and_rejects_foreign_category(): void
    {
        $other = $this->registerUser();
        $this->post('/categories', ['name' => 'Rahasia', 'type' => 'expense']);
        $foreign = Category::where('user_id', $other->id)->firstOrFail();
        $this->post('/logout');

        $user = $this->registerUser();
        $this->post('/budgets', [
            'name' => 'Curang', 'amount' => 100000, 'period' => 'monthly',
            'category_id' => $foreign->id, 'start_date' => now()->startOfMonth()->toDateString(),
        ])->assertSessionHasErrors('category_id');

        $this->post('/budgets', [
            'name' => 'Belanja', 'amount' => 100000, 'period' => 'monthly',
            'start_date' => now()->startOfMonth()->toDateString(),
        ])->assertSessionHasNoErrors();
        $this->post('/transactions', [
            'description' => 'Sabun', 'amount' => 25000, 'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $this->get('/budgets')->assertOk()->assertSee('25%')->assertSee('Rp25.000');
        $this->get('/dashboard')->assertOk()->assertSee('Belanja');
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->registerUser();
        $this->post('/logout');

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'Rahasia#123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
    }

    public function test_validation_messages_are_indonesian(): void
    {
        $this->registerUser();
        $this->post('/transactions', ['type' => 'expense', 'transaction_date' => now()->toDateString()]);
        $this->assertSame('Deskripsi wajib diisi.', session('errors')->first('description'));
    }

    public function test_chat_reply_does_not_show_raw_json(): void
    {
        $user = $this->registerUser();
        $this->mock(TransactionParser::class)->shouldReceive('parse')->andReturn(['transactions' => [[
            'description' => 'Kopi', 'amount' => 20000, 'type' => 'expense', 'transaction_date' => now()->toDateString(),
        ]]]);
        $this->post('/chat', ['message' => 'kopi 20rb']);
        $this->assertStringNotContainsString('{', $user->chatMessages()->latest('id')->first()->response);
    }

    public function test_pages_load_no_cdn_assets(): void
    {
        $this->get('/login')->assertOk()->assertSee('/css/app.css', false)
            ->assertDontSee('cdn.tailwindcss.com', false)->assertDontSee('fonts.googleapis.com', false);
        $this->assertFileExists(public_path('css/app.css'));
    }

    public function test_chat_answers_finance_questions_with_user_data(): void
    {
        $user = $this->registerUser();
        $this->post('/transactions', [
            'description' => 'Bensin', 'amount' => 40000, 'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $this->mock(TransactionParser::class)->shouldReceive('parse')
            ->withArgs(fn ($message, $image, $context) => str_contains($context, 'pengeluaran Rp40.000') && str_contains($context, 'Bensin') && str_contains($context, 'Kategori pengeluaran yang tersedia: '))
            ->andReturn(['transactions' => [], 'reply' => 'Pengeluaranmu bulan ini Rp40.000.']);

        $this->post('/chat', ['message' => 'Berapa pengeluaran saya bulan ini?'])->assertRedirect();

        $reply = $user->chatMessages()->latest('id')->first();
        $this->assertSame('processed', $reply->status);
        $this->assertSame('Pengeluaranmu bulan ini Rp40.000.', $reply->response);
        $this->assertSame(1, $user->transactions()->count());
    }

    public function test_gemini_key_is_sent_in_header_and_busy_errors_are_retried(): void
    {
        config(['services.ai.key' => 'rahasia-key', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'm']);
        \Illuminate\Support\Facades\Http::fake(['gemini.test/*' => \Illuminate\Support\Facades\Http::sequence()
            ->push(['error' => ['code' => 503]], 503)
            ->push(['candidates' => [['content' => ['parts' => [['text' => '{"transactions":[],"reply":"Halo"}']]]]]])]);

        $result = app(TransactionParser::class)->parse('halo');

        $this->assertSame('Halo', $result['reply']);
        \Illuminate\Support\Facades\Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'rahasia-key')
            && ! str_contains($request->url(), 'rahasia-key')
            && $request['generationConfig']['thinkingConfig']['thinkingLevel'] === 'medium'
            && ! isset($request['generationConfig']['temperature']));
    }

    public function test_chat_errors_never_expose_the_api_key(): void
    {
        $user = $this->registerUser();
        config(['services.ai.key' => 'rahasia-key', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'm']);
        \Illuminate\Support\Facades\Http::fake(['gemini.test/*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 503]], 503)]);

        $this->post('/chat', ['message' => 'kopi 20rb'])->assertRedirect();

        $failed = $user->chatMessages()->latest('id')->first();
        $this->assertSame('failed', $failed->status);
        $this->assertSame('Layanan AI sedang sibuk. Coba kirim lagi dalam beberapa saat.', $failed->response);
    }

    public function test_quota_errors_are_not_retried_and_explained(): void
    {
        $user = $this->registerUser();
        config(['services.ai.key' => 'k', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'm']);
        \Illuminate\Support\Facades\Http::fake(['gemini.test/*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 429]], 429)]);

        $this->post('/chat', ['message' => 'gaji 5 juta'])->assertRedirect();

        \Illuminate\Support\Facades\Http::assertSentCount(1);
        $this->assertStringContainsString('Batas pemakaian AI tercapai', $user->chatMessages()->latest('id')->first()->response);
    }

    public function test_daily_quota_error_is_explained(): void
    {
        $user = $this->registerUser();
        config(['services.ai.key' => 'k', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'm']);
        \Illuminate\Support\Facades\Http::fake(['gemini.test/*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 429, 'details' => [
            ['@type' => 'type.googleapis.com/google.rpc.QuotaFailure', 'violations' => [['quotaId' => 'GenerateRequestsPerDayPerProjectPerModel-FreeTier']]],
        ]]], 429)]);

        $this->post('/chat', ['message' => 'gaji 5 juta']);

        $this->assertStringContainsString('Kuota harian AI sudah habis', $user->chatMessages()->latest('id')->first()->response);
    }

    public function test_busy_gemini_model_falls_back_to_the_second_model(): void
    {
        config(['services.ai.key' => 'k', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'utama', 'services.ai.fallback_model' => 'cadangan']);
        \Illuminate\Support\Facades\Http::fake([
            '*/models/utama:*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 503]], 503),
            '*/models/cadangan:*' => \Illuminate\Support\Facades\Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"transactions":[],"reply":"Halo"}']]]]]]),
        ]);

        $this->assertSame('Halo', app(TransactionParser::class)->parse('halo')['reply']);
    }

    public function test_busy_error_is_kept_when_the_fallback_model_also_fails(): void
    {
        $user = $this->registerUser();
        config(['services.ai.key' => 'k', 'services.ai.provider' => 'gemini', 'services.ai.url' => 'https://gemini.test/v1beta', 'services.ai.model' => 'utama', 'services.ai.fallback_model' => 'cadangan']);
        \Illuminate\Support\Facades\Http::fake([
            '*/models/utama:*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 503]], 503),
            '*/models/cadangan:*' => \Illuminate\Support\Facades\Http::response(['error' => ['code' => 404]], 404),
        ]);

        $this->post('/chat', ['message' => 'kopi 20rb'])->assertRedirect();

        \Illuminate\Support\Facades\Http::assertSent(fn ($request) => str_contains($request->url(), '/models/cadangan:'));
        $this->assertSame('Layanan AI sedang sibuk. Coba kirim lagi dalam beberapa saat.', $user->chatMessages()->latest('id')->first()->response);
    }
}

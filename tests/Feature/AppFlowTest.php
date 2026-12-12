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
}

<?php
namespace App\Http\Controllers;
use App\Models\{ChatMessage,Transaction,Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Services\AI\TransactionParser;
use Illuminate\Http\Client\{ConnectionException,RequestException};
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;
class ChatController extends Controller
{
    public function index(Request $r){return view('chat.index',['messages'=>$r->user()->chatMessages()->latest()->get()]);}

    public function image(Request $r, ChatMessage $chatMessage)
    {
        abort_unless($chatMessage->user_id === $r->user()->id && $chatMessage->image_path, 404);

        return Storage::disk('local')->response($chatMessage->image_path);
    }

    public function store(Request $r, TransactionParser $parser)
    {
        $data = $r->validate([
            'message' => 'nullable|string|max:2000|required_without:image',
            'image' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:10240',
        ]);
        $user = $r->user();
        $imagePath = $r->file('image')?->store('chat-images');
        $message = $user->chatMessages()->create([
            'message' => $data['message'] ?? '',
            'image_path' => $imagePath,
        ]);

        try {
            $parsed = $parser->parse($data['message'] ?? '', $r->file('image'), $this->financialContext($user));
            $transactions = $parsed['transactions'] ?? [];

            if (! $transactions && ! empty($parsed['reply'])) {
                $message->update(['status' => 'processed', 'response' => trim($parsed['reply'])]);

                return redirect()->route('dashboard');
            }

            if ($parsed['clarification'] ?? null) {
                $response = $parsed['clarification'];
                $message->update([
                    'status' => 'clarification',
                    'response' => $response,
                ]);

                return redirect()->route('dashboard')->with('success', $response);
            }

            $created = DB::transaction(function () use ($transactions, $user, $message) {
                $created = 0;

                foreach ($transactions as $transaction) {
                    $validated = Validator::make($transaction, [
                        'description' => 'required|string|max:255',
                        'amount' => 'required|numeric|min:0.01|max:'.Transaction::MAX_AMOUNT,
                        'type' => 'required|in:income,expense',
                        'transaction_date' => 'required|date',
                        'category' => 'nullable|string|max:100',
                        'notes' => 'nullable|string|max:2000',
                        'items' => 'nullable|array',
                    ])->validate();
                    $receiptItems = collect($validated['items'] ?? [])->map(function ($item) {
                        return Validator::make($item, [
                            'name' => 'required|string|max:255',
                            'quantity' => 'nullable|numeric|min:0.01',
                            'price' => 'required|numeric|min:0|max:'.Transaction::MAX_AMOUNT,
                        ])->validate();
                    })->values()->all();

                    $category = null;
                    if (! empty($validated['category'])) {
                        $category = Category::where('type', $validated['type'])
                            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($validated['category']))])
                            ->where(function ($query) use ($user) {
                                $query->whereNull('user_id')->orWhere('user_id', $user->id);
                            })
                            ->first();
                    }

                    $user->transactions()->create([
                        'account_id' => $user->account->id,
                        'category_id' => $category?->id,
                        'source_message_id' => $message->id,
                        'description' => $validated['description'],
                        'amount' => $validated['amount'],
                        'type' => $validated['type'],
                        'transaction_date' => $validated['transaction_date'],
                        'notes' => $validated['notes'] ?? null,
                        'receipt_items' => $receiptItems ?: null,
                    ]);
                    $created++;
                }

                return $created;
            });

            $response = $created
                ? $created.' transaksi berhasil disimpan ke dashboard dan daftar transaksi.'
                : 'Saya membutuhkan detail transaksi yang lebih jelas.';
            $message->update([
                'status' => $created ? 'processed' : 'clarification',
                'response' => $response,
            ]);

            return redirect()->route('dashboard')->with('success', $response);
        } catch (Throwable $e) {
            report($e);
            $error = $this->friendlyError($e);
            $message->update(['status' => 'failed', 'response' => $error]);

            return back()->with('error', $error);
        }
    }

    /** Compact summary of the user's own data, so the AI can answer questions about it. */
    private function financialContext($user): string
    {
        $rp = fn ($n) => 'Rp'.number_format((float) $n, 0, ',', '.');
        $tx = $user->transactions();
        $month = [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()];
        $lastMonth = [now()->subMonthNoOverflow()->startOfMonth()->toDateString(), now()->subMonthNoOverflow()->endOfMonth()->toDateString()];
        $sum = fn ($type, $range) => (clone $tx)->where('type', $type)->whereBetween('transaction_date', $range)->sum('amount');
        $balance = $user->account->initial_balance + (clone $tx)->where('type', 'income')->sum('amount') - (clone $tx)->where('type', 'expense')->sum('amount');

        $categories = Category::whereNull('user_id')->orWhere('user_id', $user->id)->orderBy('name')->get()->groupBy('type');
        $lines = [
            // The AI must pick one of these exact names for "category", or the transaction is saved uncategorised.
            'Kategori pengeluaran yang tersedia: '.($categories['expense'] ?? collect())->pluck('name')->implode(', '),
            'Kategori pemasukan yang tersedia: '.($categories['income'] ?? collect())->pluck('name')->implode(', '),
            'Saldo saat ini: '.$rp($balance),
            'Bulan ini: pemasukan '.$rp($sum('income', $month)).', pengeluaran '.$rp($sum('expense', $month)),
            'Bulan lalu: pemasukan '.$rp($sum('income', $lastMonth)).', pengeluaran '.$rp($sum('expense', $lastMonth)),
        ];
        $byCategory = (clone $tx)->where('type', 'expense')->whereBetween('transaction_date', $month)->with('category')->get()
            ->groupBy(fn ($t) => $t->category?->name ?? 'Tanpa kategori')->map->sum('amount')->sortDesc()->take(8);
        if ($byCategory->isNotEmpty()) {
            $lines[] = 'Pengeluaran bulan ini per kategori: '.$byCategory->map(fn ($v, $k) => $k.' '.$rp($v))->implode('; ');
        }
        foreach ($user->budgets()->with('category')->get()->each->withSpent() as $b) {
            $lines[] = 'Anggaran '.$b->name.' ('.($b->category?->name ?? 'semua kategori').', '.$b->period.'): batas '.$rp($b->amount).', terpakai '.$rp($b->spent).' ('.$b->usage.'%)';
        }
        foreach ($user->savingGoals()->where('status', 'active')->get() as $g) {
            $lines[] = 'Target '.$g->name.': '.$rp($g->current_amount).' dari '.$rp($g->target_amount).($g->target_date ? ', tenggat '.$g->target_date->toDateString() : '');
        }
        $recent = (clone $tx)->with('category')->latest('transaction_date')->latest('id')->take(15)->get();
        $lines[] = $recent->isEmpty() ? 'Belum ada transaksi.' : 'Transaksi terakhir: '.$recent->map(fn ($t) => $t->transaction_date?->toDateString().' '.($t->type === 'income' ? '+' : '-').$rp($t->amount).' '.$t->description.' ['.($t->category?->name ?? '-').']')->implode('; ');

        return implode("\n", $lines);
    }

    /** Never show raw exceptions: they can carry request URLs and provider internals. */
    private function friendlyError(Throwable $e): string
    {
        if ($e instanceof ConnectionException) {
            return 'AI sedang lambat merespons. Coba kirim lagi sebentar lagi.';
        }
        if ($e instanceof RequestException) {
            $status = $e->response->status();
            if ($status === 429) {
                $quotas = collect(data_get($e->response->json(), 'error.details.*.violations.*.quotaId', []));
                logger()->warning('AI quota exceeded', ['quota' => $quotas->implode(', ')]);
                if ($quotas->contains(fn ($id) => str_contains($id, 'PerDay'))) {
                    return 'Kuota harian AI sudah habis. Coba lagi besok, atau aktifkan billing di Google AI Studio agar kuotanya lebih besar.';
                }

                return 'Batas pemakaian AI tercapai (kuota API key). Tunggu sekitar satu menit, lalu kirim lagi.';
            }
            if (in_array($status, [500, 502, 503, 504], true)) {
                return 'Layanan AI sedang sibuk. Coba kirim lagi dalam beberapa saat.';
            }

            return 'Layanan AI menolak permintaan (kode '.$status.'). Periksa AI_API_KEY dan AI_MODEL.';
        }
        if ($e instanceof ValidationException) {
            return 'Data dari AI tidak lengkap atau tidak valid: '.collect($e->errors())->flatten()->first();
        }
        if ($e instanceof RuntimeException) {
            return $e->getMessage();
        }

        return 'Pesan gagal diproses. Coba lagi.';
    }
}

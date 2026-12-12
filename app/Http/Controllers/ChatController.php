<?php
namespace App\Http\Controllers;
use App\Models\{ChatMessage,Transaction,Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Services\AI\TransactionParser;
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
            $parsed = $parser->parse($data['message'] ?? '', $r->file('image'));
            $transactions = $parsed['transactions'] ?? [];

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
                            ->where('name', $validated['category'])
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
            $message->update(['status' => 'failed', 'response' => $e->getMessage()]);

            return back()->with('error', $e->getMessage());
        }
    }
}

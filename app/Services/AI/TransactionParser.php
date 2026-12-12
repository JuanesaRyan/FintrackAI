<?php

namespace App\Services\AI;

use Illuminate\Http\Client\{ConnectionException,PendingRequest,RequestException};
use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class TransactionParser
{
    public function parse(string $message, ?UploadedFile $image = null, string $context = ''): array
    {
        $key = config('services.ai.key');
        if (!$key) {
            throw new RuntimeException('AI belum dikonfigurasi. Tambahkan AI_API_KEY di .env.');
        }
        if ($image && config('services.ai.provider') !== 'gemini') {
            throw new RuntimeException('Scan foto hanya tersedia saat provider AI menggunakan Gemini.');
        }

        $prompt = 'Extract Indonesian finance transactions as JSON: {"transactions":[{"description":"string","amount":number,"type":"income|expense","transaction_date":"YYYY-MM-DD","category":"string|null","notes":"string|null","items":[{"name":"string","quantity":number,"price":number}]}],"clarification":"string|null","reply":"string|null"}. Never invent missing amounts, item prices, quantities, or dates. Use today as provided by the application context.'
            .' For category, use exactly one of the available category names for that type listed in the financial data, or null if none fits.'
            .' If the message records new income or spending, fill transactions. If it is incomplete, ask in clarification.'
            .' If it is instead a question or request about the user\'s finances (totals, biggest category, budgets, savings, analysis, advice), leave transactions empty and answer in reply,'
            .' in Indonesian, in at most 6 short sentences or bullet lines, using only the financial data below; format money like Rp1.250.000. If the data cannot answer it, say what is missing.'
            .' For general questions unrelated to money, answer briefly in reply and steer back to finances.';
        if ($image) {
            $prompt .= ' This is a receipt photo. Read the merchant, total amount, date, and line items when visible; create one expense transaction for the receipt total unless the user message requests another interpretation.';
        }
        $userPrompt = 'Today is '.now()->toDateString().'.'.($context !== '' ? "\nUser financial data:\n".$context : '')."\nMessage: ".$message;

        if (config('services.ai.provider') === 'gemini') {
            $url = rtrim(config('services.ai.url'), '/').'/models/'.config('services.ai.model').':generateContent';
            $parts = [['text' => $prompt."\n".$userPrompt]];
            if ($image) {
                $parts[] = [
                    'inline_data' => [
                        'mime_type' => $image->getMimeType(),
                        'data' => base64_encode($image->getContent()),
                    ],
                ];
            }

            // Key goes in a header, never the URL, so it cannot leak through exception messages or logs.
            $response = $this->client()->withHeaders(['x-goog-api-key' => $key])->post($url, [
                'contents' => [
                    ['role' => 'user', 'parts' => $parts],
                ],
                // Gemini 3 defaults to medium/high thinking, which made replies take 25-55 s; this task needs little.
                // Temperature stays at the default 1.0: Google warns lower values can make Gemini 3 loop.
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'thinkingConfig' => ['thinkingLevel' => config('services.ai.thinking_level')],
                ],
            ])->throw();
            $content = data_get($response->json(), 'candidates.0.content.parts.0.text');
        } else {
            $response = $this->client()->withToken($key)->post(config('services.ai.url'), [
                'model' => config('services.ai.model'),
                'temperature' => 0,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => $prompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ])->throw();
            $content = data_get($response->json(), 'choices.0.message.content');
        }

        $data = json_decode($content ?: '', true);
        if (!is_array($data) || (!is_array($data['transactions'] ?? null) && empty($data['reply']))) {
            throw new RuntimeException('Gemini mengembalikan format transaksi yang tidak valid.');
        }

        return $data;
    }

    /** Retries busy (5xx) and timed-out calls twice; Gemini often returns 503 under high demand. 429 is a quota limit, so retrying only burns more quota. */
    private function client(): PendingRequest
    {
        return Http::timeout(40)->retry(3, 1500, fn ($e) => $e instanceof ConnectionException
            || ($e instanceof RequestException && in_array($e->response->status(), [500, 502, 503, 504], true)));
    }
}

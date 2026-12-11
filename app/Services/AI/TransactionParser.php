<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class TransactionParser
{
    public function parse(string $message, ?UploadedFile $image = null): array
    {
        $key = config('services.ai.key');
        if (!$key) {
            throw new RuntimeException('AI belum dikonfigurasi. Tambahkan AI_API_KEY di .env.');
        }
        if ($image && config('services.ai.provider') !== 'gemini') {
            throw new RuntimeException('Scan foto hanya tersedia saat provider AI menggunakan Gemini.');
        }

        $prompt = 'Extract Indonesian finance transactions as JSON: {"transactions":[{"description":"string","amount":number,"type":"income|expense","transaction_date":"YYYY-MM-DD","category":"string|null","notes":"string|null","items":[{"name":"string","quantity":number,"price":number}]}],"clarification":"string|null"}. Never invent missing amounts, item prices, quantities, or dates. Use today as provided by the application context.';
        if ($image) {
            $prompt .= ' This is a receipt photo. Read the merchant, total amount, date, and line items when visible; create one expense transaction for the receipt total unless the user message requests another interpretation.';
        }
        $userPrompt = 'Today is '.now()->toDateString().'. Message: '.$message;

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

            $response = Http::timeout(20)->post($url.'?key='.urlencode($key), [
                'contents' => [
                    ['role' => 'user', 'parts' => $parts],
                ],
                'generationConfig' => [
                    'temperature' => 0,
                    'responseMimeType' => 'application/json',
                ],
            ])->throw();
            $content = data_get($response->json(), 'candidates.0.content.parts.0.text');
        } else {
            $response = Http::withToken($key)->timeout(20)->post(config('services.ai.url'), [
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
        if (!is_array($data) || !isset($data['transactions']) || !is_array($data['transactions'])) {
            throw new RuntimeException('Gemini mengembalikan format transaksi yang tidak valid.');
        }

        return $data;
    }
}

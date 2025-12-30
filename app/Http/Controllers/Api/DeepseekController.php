<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepseekController extends Controller
{
    /**
     * Proxy Deepseek API requests from the gateway
     * This is used when shared hosting blocks outbound connections from Node.js
     */
    public function generate(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
            'prompt' => 'required|string',
        ]);

        $apiKey = $request->input('api_key');
        $prompt = $request->input('prompt');

        Log::info('Deepseek PHP Proxy Request', ['prompt_length' => strlen($prompt)]);

        // Extend execution time for slow AI responses (Deepseek can take >30s)
        set_time_limit(120);

        try {
            $apiUrl = "https://api.deepseek.com/chat/completions";

            $payload = [
                'model' => 'deepseek-chat',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Kamu adalah asisten WhatsApp yang profesional, ringkas, dan membantu. Gunakan teks polos (tanpa markdown).'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'stream' => false,
                'temperature' => 1.3
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post($apiUrl, $payload);

            if ($response->successful()) {
                $result = $response->json();
                $replyText = $result['choices'][0]['message']['content'] ?? null;

                if ($replyText) {
                    Log::info('Deepseek PHP Proxy Success', ['reply_length' => strlen($replyText)]);
                    return response()->json([
                        'success' => true,
                        'reply' => $replyText
                    ]);
                } else {
                    Log::warning('Deepseek PHP Proxy Empty Response', ['result' => $result]);
                    return response()->json([
                        'success' => false,
                        'error' => 'Deepseek returned an empty response'
                    ], 500);
                }
            } else {
                $error = $response->json()['error']['message'] ?? 'Unknown error';
                Log::error('Deepseek PHP Proxy Failed', ['error' => $error, 'status' => $response->status()]);
                return response()->json([
                    'success' => false,
                    'error' => $error
                ], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Deepseek PHP Proxy Exception', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

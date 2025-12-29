<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiController extends Controller
{
    /**
     * Proxy Gemini API requests from the gateway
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

        Log::info('Gemini PHP Proxy Request', ['prompt_length' => strlen($prompt)]);

        try {
            $geminiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key={$apiKey}";


            $payload = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            [
                                'text' => "Kamu adalah asisten WhatsApp yang profesional, ringkas, dan membantu. Gunakan teks polos (tanpa markdown).\n\nPertanyaan:\n" . $prompt
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ]
            ];

            $response = Http::timeout(30)->post($geminiUrl, $payload);

            if ($response->successful()) {
                $result = $response->json();
                $replyText = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if ($replyText) {
                    Log::info('Gemini PHP Proxy Success', ['reply_length' => strlen($replyText)]);
                    return response()->json([
                        'success' => true,
                        'reply' => $replyText
                    ]);
                } else {
                    Log::warning('Gemini PHP Proxy Empty Response', ['result' => $result]);
                    return response()->json([
                        'success' => false,
                        'error' => 'Gemini returned an empty response'
                    ], 500);
                }
            } else {
                $error = $response->json()['error']['message'] ?? 'Unknown error';
                Log::error('Gemini PHP Proxy Failed', ['error' => $error, 'status' => $response->status()]);
                return response()->json([
                    'success' => false,
                    'error' => $error
                ], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Gemini PHP Proxy Exception', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

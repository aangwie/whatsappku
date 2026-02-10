<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiController extends Controller
{
    /**
     * Unified AI proxy for multiple providers.
     * This is used when shared hosting blocks outbound connections from Node.js
     */
    public function generate(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
            'prompt' => 'required|string',
            'provider' => 'required|string|in:deepseek,gemini,zepai,chatgpt',
        ]);

        $apiKey = $request->input('api_key');
        $prompt = $request->input('prompt');
        $provider = $request->input('provider');

        Log::info("AI Proxy Request ({$provider})", ['prompt_length' => strlen($prompt)]);

        // Extend execution time for slow AI responses
        set_time_limit(120);

        try {
            switch ($provider) {
                case 'deepseek':
                    return $this->handleDeepseek($apiKey, $prompt);
                case 'gemini':
                    return $this->handleGemini($apiKey, $prompt);
                case 'zepai':
                    return $this->handleZepai($apiKey, $prompt);
                case 'chatgpt':
                    return $this->handleChatGPT($apiKey, $prompt);
                default:
                    return response()->json([
                        'success' => false,
                        'error' => 'Unknown provider: ' . $provider
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error("AI Proxy Exception ({$provider})", ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle Deepseek API
     */
    private function handleDeepseek(string $apiKey, string $prompt)
    {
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

        return $this->parseOpenAIResponse($response, 'Deepseek');
    }

    /**
     * Handle Gemini API
     */
    private function handleGemini(string $apiKey, string $prompt)
    {
        $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $apiKey;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'systemInstruction' => [
                'parts' => [
                    ['text' => 'Kamu adalah asisten WhatsApp yang profesional, ringkas, dan membantu. Gunakan teks polos (tanpa markdown).']
                ]
            ],
            'generationConfig' => [
                'temperature' => 1.0,
                'maxOutputTokens' => 1024
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($apiUrl, $payload);

        if ($response->successful()) {
            $result = $response->json();
            $replyText = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($replyText) {
                Log::info('Gemini Proxy Success', ['reply_length' => strlen($replyText)]);
                return response()->json([
                    'success' => true,
                    'reply' => $replyText
                ]);
            } else {
                Log::warning('Gemini Proxy Empty Response', ['result' => $result]);
                return response()->json([
                    'success' => false,
                    'error' => 'Gemini returned an empty response'
                ], 500);
            }
        } else {
            $error = $response->json()['error']['message'] ?? 'Unknown error';
            Log::error('Gemini Proxy Failed', ['error' => $error, 'status' => $response->status()]);
            return response()->json([
                'success' => false,
                'error' => $error
            ], $response->status());
        }
    }

    /**
     * Handle ZepAi API
     */
    private function handleZepai(string $apiKey, string $prompt)
    {
        // ZepAi uses OpenAI-compatible API
        $apiUrl = "https://api.getzep.com/v1/chat/completions";

        $payload = [
            'model' => 'zep-1',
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
            'stream' => false
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Api-Key ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($apiUrl, $payload);

        return $this->parseOpenAIResponse($response, 'ZepAi');
    }

    /**
     * Handle ChatGPT (OpenAI) API
     */
    private function handleChatGPT(string $apiKey, string $prompt)
    {
        $apiUrl = "https://api.openai.com/v1/chat/completions";

        $payload = [
            'model' => 'gpt-4o-mini',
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
            'temperature' => 1.0
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($apiUrl, $payload);

        return $this->parseOpenAIResponse($response, 'ChatGPT');
    }

    /**
     * Parse OpenAI-compatible API response
     */
    private function parseOpenAIResponse($response, string $providerName)
    {
        if ($response->successful()) {
            $result = $response->json();
            $replyText = $result['choices'][0]['message']['content'] ?? null;

            if ($replyText) {
                Log::info("{$providerName} Proxy Success", ['reply_length' => strlen($replyText)]);
                return response()->json([
                    'success' => true,
                    'reply' => $replyText
                ]);
            } else {
                Log::warning("{$providerName} Proxy Empty Response", ['result' => $result]);
                return response()->json([
                    'success' => false,
                    'error' => "{$providerName} returned an empty response"
                ], 500);
            }
        } else {
            $error = $response->json()['error']['message'] ?? 'Unknown error';
            Log::error("{$providerName} Proxy Failed", ['error' => $error, 'status' => $response->status()]);
            return response()->json([
                'success' => false,
                'error' => $error
            ], $response->status());
        }
    }
}

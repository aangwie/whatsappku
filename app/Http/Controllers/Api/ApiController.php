<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    /**
     * Send a WhatsApp message
     * 
     * Parameters:
     * - nomor_pengirim: The sender phone number (device's phone number)
     * - nomor_penerima: The recipient phone number
     * - pesan: The message content
     * - api_key: The client's API key (validated by middleware or passed in body)
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nomor_pengirim' => 'required|string|max:20',
            'nomor_penerima' => 'required|string|max:20',
            'pesan' => 'required|string|max:4096',
            'api_key' => 'nullable|string',
        ]);

        $senderNumber = $request->input('nomor_pengirim');
        $recipient = $request->input('nomor_penerima');
        $message = $request->input('pesan');

        // Format phone number: change 08xxx to 628xxx
        if (substr($recipient, 0, 1) === '0') {
            $recipient = '62' . substr($recipient, 1);
        }

        $user = $request->input('api_user');

        // Gateway URL from settings
        $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));

        // Find device by sender phone number
        $device = $user->devices()
            ->where('phone_number', $senderNumber)
            ->where('status', 'connected')
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'error' => 'Perangkat tidak ditemukan atau belum terhubung dengan nomor pengirim: ' . $senderNumber
            ], 404);
        }

        try {
            $response = Http::asForm()->timeout(30)->post("{$gatewayUrl}/send", [
                'device_id' => $device->id,
                'sender' => $device->phone_number,
                'recipient' => $recipient,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Message::create([
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'sender' => $device->phone_number,
                    'recipient' => $recipient,
                    'content' => $message,
                    'status' => 'sent',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Pesan berhasil dikirim',
                    'data' => [
                        'sender' => $device->phone_number,
                        'recipient' => $recipient,
                        'timestamp' => now()->toIso8601String(),
                    ]
                ]);
            }

            $error = $response->json('error') ?? 'Failed to send message';

            Message::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'sender' => $device->phone_number,
                'recipient' => $recipient,
                'content' => $message,
                'status' => 'failed',
                'error_message' => $error,
            ]);

            return response()->json([
                'success' => false,
                'error' => $error
            ], 400);

        } catch (\Exception $e) {
            Message::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'sender' => $device->phone_number,
                'recipient' => $recipient,
                'content' => $message,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Gateway error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check device/connection status
     */
    public function status(Request $request)
    {
        $user = $request->input('api_user');

        $devices = $user->devices()->get()->map(function ($device) {
            return [
                'id' => $device->id,
                'name' => $device->name,
                'phone_number' => $device->phone_number,
                'status' => $device->status,
                'last_connected_at' => $device->last_connected_at?->toIso8601String(),
            ];
        });

        $connectedCount = $devices->where('status', 'connected')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'device_limit' => $user->device_limit,
                ],
                'devices' => $devices,
                'summary' => [
                    'total_devices' => $devices->count(),
                    'connected_devices' => $connectedCount,
                ]
            ]
        ]);
    }
}

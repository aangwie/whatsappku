<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ClientMessageController extends Controller
{
    /**
     * Show message form
     */
    public function index()
    {
        $user = auth()->user();
        $devices = $user->devices()->where('status', 'connected')->get();
        $allMessages = $user->messages()->orderBy('created_at', 'desc')->get();

        return view('client.messages.index', compact('devices', 'allMessages'));
    }

    /**
     * Send message
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'recipient' => 'required|string|max:20',
            'message' => 'required|string|max:4096',
        ]);

        // Format phone number: change 08xxx to 628xxx
        if (substr($validated['recipient'], 0, 1) === '0') {
            $validated['recipient'] = '62' . substr($validated['recipient'], 1);
        }

        $user = auth()->user();
        $device = $user->devices()->where('id', $validated['device_id'])->first();

        if (!$device) {
            return back()->withErrors(['device_id' => 'Perangkat tidak valid.']);
        }

        if (!$device->isConnected()) {
            return back()->withErrors(['device_id' => 'Perangkat tidak terhubung.']);
        }

        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            $response = Http::timeout(30)->post("{$gatewayUrl}/send", [
                'device_id' => $device->id,
                'sender' => $device->phone_number,
                'recipient' => $validated['recipient'],
                'message' => $validated['message'],
            ]);

            if ($response->successful()) {
                Message::create([
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'sender' => $device->phone_number ?? 'unknown',
                    'recipient' => $validated['recipient'],
                    'content' => $validated['message'],
                    'status' => 'sent',
                ]);

                return back()->with('success', 'Pesan berhasil dikirim!');
            }

            $error = $response->json('error') ?? 'Gagal mengirim pesan';

            Message::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'sender' => $device->phone_number ?? 'unknown',
                'recipient' => $validated['recipient'],
                'content' => $validated['message'],
                'status' => 'failed',
                'error_message' => $error,
            ]);

            return back()->withErrors(['message' => $error]);

        } catch (\Exception $e) {
            Message::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'sender' => $device->phone_number ?? 'unknown',
                'recipient' => $validated['recipient'],
                'content' => $validated['message'],
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Error gateway: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete all messages for this client
     */
    public function deleteAll()
    {
        $user = auth()->user();
        $deleted = $user->messages()->delete();

        return back()->with('success', "Berhasil menghapus {$deleted} pesan.");
    }
}

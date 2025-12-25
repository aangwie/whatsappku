<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Message;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminMessageController extends Controller
{
    /**
     * Show message form
     */
    public function index()
    {
        $adminDevices = Device::where('user_id', auth()->id())
            ->where('status', 'connected')
            ->get();

        $clients = User::where('role', 'client')
            ->where('is_active', true)
            ->with([
                'devices' => function ($query) {
                    $query->where('status', 'connected');
                }
            ])
            ->get();

        $recentMessages = Message::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.messages.index', compact('adminDevices', 'clients', 'recentMessages'));
    }

    /**
     * Send test message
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

        $device = Device::with('user')->find($validated['device_id']);

        if (!$device || !$device->isConnected()) {
            return back()->withErrors(['device_id' => 'Selected device is not connected.']);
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
                // Log message
                Message::create([
                    'user_id' => $device->user_id,
                    'device_id' => $device->id,
                    'sender' => $device->phone_number ?? 'unknown',
                    'recipient' => $validated['recipient'],
                    'content' => $validated['message'],
                    'status' => 'sent',
                ]);

                return back()->with('success', 'Message sent successfully!');
            }

            $error = $response->json('error') ?? 'Failed to send message';
            return back()->withErrors(['message' => $error]);

        } catch (\Exception $e) {
            return back()->withErrors(['message' => 'Gateway error: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete all message history
     */
    public function deleteAll()
    {
        Message::truncate();
        return back()->with('success', 'Seluruh riwayat pesan telah dihapus!');
    }
}

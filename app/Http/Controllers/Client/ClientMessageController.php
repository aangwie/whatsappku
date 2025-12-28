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
        $groups = $user->contactGroups()->with('contacts')->get();

        return view('client.messages.index', compact('devices', 'allMessages', 'groups'));
    }

    /**
     * Send message
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'type' => 'required|in:individual,group',
            'recipient' => 'required_if:type,individual|nullable|string|max:20',
            'group_id' => 'required_if:type,group|nullable|exists:contact_groups,id',
            'message' => 'required|string|max:4096',
        ]);

        $user = auth()->user();

        if (!$user->canSendMessage()) {
            return back()->withErrors(['message' => 'Anda telah mencapai batas pengiriman pesan paket Anda. Silakan upgrade paket Anda untuk terus mengirim pesan.']);
        }

        $device = $user->devices()->where('id', $validated['device_id'])->first();

        if (!$device || !$device->isConnected()) {
            return back()->withErrors(['device_id' => 'Perangkat tidak valid atau tidak terhubung.']);
        }

        $recipients = [];
        if ($validated['type'] === 'individual') {
            $recipient = $validated['recipient'];
            if (substr($recipient, 0, 1) === '0') {
                $recipient = '62' . substr($recipient, 1);
            }
            $recipients[] = $recipient;
        } else {
            $group = $user->contactGroups()->find($validated['group_id']);
            if (!$group) {
                return back()->withErrors(['group_id' => 'Grup tidak ditemukan.']);
            }
            $recipients = $group->contacts()->pluck('phone_number')->toArray();

            if (empty($recipients)) {
                return back()->withErrors(['group_id' => 'Grup ini tidak memiliki kontak.']);
            }
        }

        $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
        $successCount = 0;
        $failCount = 0;

        $errors = [];

        foreach ($recipients as $recipient) {
            try {
                $response = Http::asForm()->timeout(30)->post("{$gatewayUrl}/send", [
                    'device_id' => $device->id,
                    'sender' => $device->phone_number,
                    'recipient' => $recipient,
                    'message' => $validated['message'],
                ]);

                if ($response->successful()) {
                    Message::create([
                        'user_id' => $user->id,
                        'device_id' => $device->id,
                        'sender' => $device->phone_number ?? 'unknown',
                        'recipient' => $recipient,
                        'content' => $validated['message'],
                        'status' => 'sent',
                    ]);
                    $successCount++;
                } else {
                    $errorMsg = $response->json('error') ?? $response->body() ?? 'Gagal mengirim pesan';
                    Message::create([
                        'user_id' => $user->id,
                        'device_id' => $device->id,
                        'sender' => $device->phone_number ?? 'unknown',
                        'recipient' => $recipient,
                        'content' => $validated['message'],
                        'status' => 'failed',
                        'error_message' => $errorMsg,
                    ]);
                    $failCount++;
                    $errors[] = "$recipient: $errorMsg";
                }
            } catch (\Exception $e) {
                $errorMsg = $e->getMessage();
                Message::create([
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'sender' => $device->phone_number ?? 'unknown',
                    'recipient' => $recipient,
                    'content' => $validated['message'],
                    'status' => 'failed',
                    'error_message' => $errorMsg,
                ]);
                $failCount++;
                $errors[] = "$recipient: $errorMsg";
            }
        }

        $msg = "Pesan terkirim ke {$successCount} penerima";
        if ($failCount > 0) {
            $msg .= ", namun gagal ke {$failCount} penerima.";
            return back()->with('success', $msg)->with('error_details', $errors);
        }

        return back()->with('success', "Pesan berhasil dikirim ke {$successCount} penerima!");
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

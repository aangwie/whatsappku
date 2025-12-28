<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ClientMultimediaMessageController extends Controller
{
    /**
     * Show multimedia message form
     */
    public function index()
    {
        $user = auth()->user();
        $devices = $user->devices()->where('status', 'connected')->get();
        $contactGroups = $user->contactGroups()->with('contacts')->get();

        return view('client.messages.multimedia', compact('devices', 'contactGroups'));
    }

    /**
     * Send multimedia message
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'target_type' => 'required|in:individual,group',
            'recipient_number' => 'required_if:target_type,individual|nullable|string',
            'contact_group_id' => 'required_if:target_type,group|nullable|exists:contact_groups,id',
            'media_type' => 'required|in:image,audio,video',
            'file' => 'required|file|max:10240', // Max 10MB
            'caption' => 'nullable|string|max:2000',
        ]);

        $user = auth()->user();

        if (!$user->canSendMessage()) {
            return back()->withErrors(['message' => 'Anda telah mencapai batas pengiriman pesan paket Anda. Silakan upgrade paket Anda untuk terus mengirim pesan.']);
        }

        $device = $user->devices()->where('id', $validated['device_id'])->first();

        if (!$device || !$device->isConnected()) {
            return back()->withErrors(['device_id' => 'Perangkat tidak valid atau tidak terhubung.']);
        }

        // Determine recipients
        $recipients = [];
        if ($validated['target_type'] === 'individual') {
            $number = $validated['recipient_number'];
            if (substr($number, 0, 1) === '0') {
                $number = '62' . substr($number, 1);
            }
            $recipients[] = $number;
        } else {
            $group = $user->contactGroups()->find($validated['contact_group_id']);
            if ($group) {
                // If using relationship to get contacts
                $recipients = $group->contacts()->pluck('phone_number')->toArray();
            }
        }

        if (empty($recipients)) {
            return back()->withErrors(['message' => 'Tidak ada penerima yang valid.']);
        }

        // Handle File Upload
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        // Store in public disk to ensure it's in storage/app/public/media
        $filePath = $file->storeAs('media', $fileName, 'public');
        $fileUrl = asset('storage/media/' . $fileName);
        $absolutePath = storage_path('app/public/media/' . $fileName);

        // Gateway URL
        $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
        $successCount = 0;
        $failCount = 0;

        $errors = [];

        foreach ($recipients as $recipient) {
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->timeout(60)->post("{$gatewayUrl}/send-media", [
                            'device_id' => (string) $device->id,
                            'sender' => $device->phone_number,
                            'recipient' => $recipient,
                            'type' => $validated['media_type'],
                            'url' => $fileUrl,
                            'file_path' => $absolutePath,
                            'caption' => $validated['caption'] ?? '',
                        ]);

                if ($response->successful()) {
                    Message::create([
                        'user_id' => $user->id,
                        'device_id' => $device->id,
                        'sender' => $device->phone_number,
                        'recipient' => $recipient,
                        'content' => ($validated['caption'] ?? '') . " [{$validated['media_type']}]",
                        'status' => 'sent',
                        'type' => 'multimedia',
                    ]);
                    $successCount++;
                } else {
                    $errorMsg = $response->json('error') ?? $response->body() ?? 'Unknown Gateway Error';
                    Message::create([
                        'user_id' => $user->id,
                        'device_id' => $device->id,
                        'sender' => $device->phone_number,
                        'recipient' => $recipient,
                        'content' => ($validated['caption'] ?? '') . " [{$validated['media_type']}]",
                        'status' => 'failed',
                        'error_message' => $errorMsg,
                        'type' => 'multimedia',
                    ]);
                    $failCount++;
                    $errors[] = "$recipient: $errorMsg";
                }
            } catch (\Exception $e) {
                $errorMsg = $e->getMessage();
                Message::create([
                    'user_id' => $user->id,
                    'device_id' => $device->id,
                    'sender' => $device->phone_number,
                    'recipient' => $recipient,
                    'content' => ($validated['caption'] ?? '') . " [{$validated['media_type']}]",
                    'status' => 'failed',
                    'error_message' => $errorMsg,
                    'type' => 'multimedia',
                ]);
                $failCount++;
                $errors[] = "$recipient: $errorMsg";
            }
        }

        $msg = "Pesan sedang diproses. Berhasil: $successCount, Gagal: $failCount";
        if (!empty($errors)) {
            $msg .= ". Error: " . implode(', ', array_slice($errors, 0, 3));
            if (count($errors) > 3)
                $msg .= ", ...";
        }

        if ($failCount > 0) {
            return back()->with('success', $msg)->with('error_details', $errors);
        }

        return back()->with('success', $msg);
    }
}

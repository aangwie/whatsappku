<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Message;
use App\Models\Setting;
use App\Models\User;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminMessageController extends Controller
{
    /**
     * Show message form
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $adminDevices = Device::where('user_id', $user->id)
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

        $query = Message::with('user');

        // Filter Logic
        if ($request->has('filter_user')) {
            $filter = $request->filter_user;
            if ($filter === 'admin') {
                $query->where('user_id', $user->id);
            } elseif ($filter === 'clients') {
                $query->whereHas('user', function ($q) {
                    $q->where('role', 'client');
                });
            } elseif (str_starts_with($filter, 'client_')) {
                $clientId = substr($filter, 7);
                $query->where('user_id', $clientId);
            }
        }

        $recentMessages = $query->orderBy('created_at', 'desc')
            ->limit(500) // Increase limit for history
            ->get();

        $groups = $user->contactGroups()->with('contacts')->get();

        return view('admin.messages.index', compact('adminDevices', 'clients', 'recentMessages', 'groups'));
    }

    /**
     * Send test message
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

        $device = Device::with('user')->find($validated['device_id']);

        if (!$device || !$device->isConnected()) {
            return back()->withErrors(['device_id' => 'Selected device is not connected.']);
        }

        $user = auth()->user();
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
                return back()->withErrors(['group_id' => 'Group not found.']);
            }
            $recipients = $group->contacts()->pluck('phone_number')->toArray();

            if (empty($recipients)) {
                return back()->withErrors(['group_id' => 'This group has no contacts.']);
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
                        'user_id' => $device->user_id,
                        'device_id' => $device->id,
                        'sender' => $device->phone_number ?? 'unknown',
                        'recipient' => $recipient,
                        'content' => $validated['message'],
                        'status' => 'sent',
                    ]);
                    $successCount++;
                } else {
                    $errorMsg = $response->json('error') ?? $response->body() ?? 'Failed to send message';
                    Message::create([
                        'user_id' => $device->user_id,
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
                    'user_id' => $device->user_id,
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

        $msg = "Sent to {$successCount} recipients";
        if ($failCount > 0) {
            $msg .= ", failed for {$failCount}.";
            return back()->with('success', $msg)->with('error_details', $errors);
        }

        return back()->with('success', "Message sent to {$successCount} recipients!");
    }

    /**
     * Delete all message history
     */
    public function deleteAll(Request $request)
    {
        $target = $request->input('target', 'all');

        if ($target === 'admin') {
            Message::where('user_id', auth()->id())->delete();
            $msg = 'Riwayat pesan Admin telah dihapus!';
        } elseif ($target === 'clients') {
            Message::whereHas('user', function ($q) {
                $q->where('role', 'client');
            })->delete();
            $msg = 'Riwayat pesan Client telah dihapus!';
        } elseif (str_starts_with($target, 'client_')) {
            $clientId = substr($target, 7);
            Message::where('user_id', $clientId)->delete();
            $msg = 'Riwayat pesan Client terpilih telah dihapus!';
        } else {
            Message::truncate(); // Fallback/Default to all
            $msg = 'Seluruh riwayat pesan telah dihapus!';
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete single message
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus');
    }
}

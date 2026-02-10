<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeviceController extends Controller
{
    /**
     * Display list of devices
     */
    public function index()
    {
        $user = auth()->user();
        $devices = $user->devices()->orderBy('created_at', 'desc')->get();
        $canAddDevice = $user->canAddDevice();

        return view('client.devices.index', compact('devices', 'canAddDevice'));
    }

    /**
     * Show create device form with QR code
     */
    public function create()
    {
        $user = auth()->user();

        if (!$user->canAddDevice()) {
            return redirect()->route('client.devices.index')
                ->withErrors(['limit' => 'You have reached your device limit.']);
        }

        return view('client.devices.create');
    }

    /**
     * Store new device and initiate QR code generation
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->canAddDevice()) {
            return redirect()->route('client.devices.index')
                ->withErrors(['limit' => 'You have reached your device limit.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'webhook_url' => 'nullable|url|max:255',
<<<<<<< HEAD
            'webhook_type' => 'required|in:none,url,deepseek,gemini,chatgpt,groq,claude,zepai',
            'ai_api_key' => 'nullable|string|max:255',
=======
            'webhook_type' => 'required|in:none,url,deepseek,gemini,zepai,chatgpt',
            'deepseek_api_key' => 'nullable|string|max:255',
            'gemini_api_key' => 'nullable|string|max:255',
            'zepai_api_key' => 'nullable|string|max:255',
            'chatgpt_api_key' => 'nullable|string|max:255',
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
        ]);

        $apiKeys = [];
        if (in_array($validated['webhook_type'], ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai'])) {
            $column = $validated['webhook_type'] . '_api_key';
            $apiKeys[$column] = $validated['ai_api_key'];
        }

        $device = Device::create(array_merge([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'webhook_url' => $validated['webhook_url'] ?? null,
            'webhook_type' => $validated['webhook_type'],
<<<<<<< HEAD
=======
            'deepseek_api_key' => $validated['deepseek_api_key'] ?? null,
            'gemini_api_key' => $validated['gemini_api_key'] ?? null,
            'zepai_api_key' => $validated['zepai_api_key'] ?? null,
            'chatgpt_api_key' => $validated['chatgpt_api_key'] ?? null,
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
            'status' => 'pending',
        ], $apiKeys));

        // Sync with gateway
        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            Http::timeout(5)->post("{$gatewayUrl}/set-webhook", [
                'device_id' => $device->id,
                'webhook_url' => $device->webhook_url,
                'webhook_type' => $device->webhook_type,
<<<<<<< HEAD
                'api_key' => $device->{$validated['webhook_type'] . '_api_key'} ?? null,
=======
                'deepseek_api_key' => $device->deepseek_api_key,
                'gemini_api_key' => $device->gemini_api_key,
                'zepai_api_key' => $device->zepai_api_key,
                'chatgpt_api_key' => $device->chatgpt_api_key,
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                'app_url' => url('/'),
            ]);
        } catch (\Exception $e) {
            // Log or ignore
        }

        return redirect()->route('client.devices.connect', $device)
            ->with('success', 'Device created. Please scan the QR code to connect.');
    }

    /**
     * Show QR code connection page
     */
    public function connect(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403, 'Keamanan: Perangkat ini bukan milik akun Anda.');
        }

        return view('client.devices.connect', compact('device'));
    }

    /**
     * Show edit device form
     */
    public function edit(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403, 'Keamanan: Perangkat ini bukan milik akun Anda.');
        }

        return view('client.devices.edit', compact('device'));
    }

    /**
     * Update device settings
     */
    public function update(Request $request, Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403, 'Keamanan: Perangkat ini bukan milik akun Anda.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'webhook_url' => 'nullable|url|max:255',
<<<<<<< HEAD
            'webhook_type' => 'required|in:none,url,deepseek,gemini,chatgpt,groq,claude,zepai',
            'ai_api_key' => 'nullable|string|max:255',
=======
            'webhook_type' => 'required|in:none,url,deepseek,gemini,zepai,chatgpt',
            'deepseek_api_key' => 'nullable|string|max:255',
            'gemini_api_key' => 'nullable|string|max:255',
            'zepai_api_key' => 'nullable|string|max:255',
            'chatgpt_api_key' => 'nullable|string|max:255',
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
        ]);

        // Map ai_api_key to specific column for database storage
        if (in_array($validated['webhook_type'], ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai'])) {
            $column = $validated['webhook_type'] . '_api_key';
            $validated[$column] = $validated['ai_api_key'];
        }
        unset($validated['ai_api_key']);

        $device->update($validated);

        // Sync with gateway
        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            Http::timeout(5)->post("{$gatewayUrl}/set-webhook", [
                'device_id' => $device->id,
                'webhook_url' => $device->webhook_url,
                'webhook_type' => $device->webhook_type,
<<<<<<< HEAD
                'api_key' => $device->{$validated['webhook_type'] . '_api_key'} ?? null,
=======
                'deepseek_api_key' => $device->deepseek_api_key,
                'gemini_api_key' => $device->gemini_api_key,
                'zepai_api_key' => $device->zepai_api_key,
                'chatgpt_api_key' => $device->chatgpt_api_key,
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                'app_url' => url('/'),
            ]);
        } catch (\Exception $e) {
            // Log or ignore
        }

        return redirect()->route('client.devices.index')
            ->with('success', 'Device updated successfully.');
    }

    /**
     * Get QR code from gateway
     */
    public function getQrCode(Device $device, Request $request)
    {
        if ($device->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $force = $request->query('force') === 'true' ? '?force=true' : '';
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            $response = Http::timeout(30)->get("{$gatewayUrl}/qr/{$device->id}{$force}");

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['error' => 'Failed to get QR code'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gateway not available: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Check device connection status
     */
    public function checkStatus(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            $response = Http::timeout(10)->get("{$gatewayUrl}/status/{$device->id}");

            if ($response->successful()) {
                $data = $response->json();

                // Update device status in database
                if (isset($data['status'])) {
                    $device->status = $data['status'];
                    if ($data['status'] === 'connected' && isset($data['phone_number'])) {
                        $device->phone_number = $data['phone_number'];
                        $device->last_connected_at = now();
                    }
                    $device->save();
                }

                return response()->json($data);
            }

            return response()->json(['status' => $device->status]);
        } catch (\Exception $e) {
            return response()->json(['status' => $device->status, 'error' => 'Gateway not available']);
        }
    }

    /**
     * Disconnect device
     */
    public function disconnect(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403, 'Keamanan: Perangkat ini bukan milik akun Anda.');
        }

        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            Http::timeout(10)->post("{$gatewayUrl}/disconnect/{$device->id}");
        } catch (\Exception $e) {
            // Gateway might be offline, just update local status
        }

        $device->status = 'disconnected';
        $device->session_data = null;
        $device->save();

        return redirect()->route('client.devices.index')
            ->with('success', 'Device disconnected successfully.');
    }

    /**
     * Delete device
     */
    public function destroy(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            abort(403, 'Keamanan: Perangkat ini bukan milik akun Anda.');
        }

        // Try to disconnect from gateway first
        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            Http::timeout(10)->post("{$gatewayUrl}/disconnect/{$device->id}");
        } catch (\Exception $e) {
            // Gateway might be offline
        }

        $device->delete();

        return redirect()->route('client.devices.index')
            ->with('success', 'Device deleted successfully.');
    }

    /**
     * Get device logs from gateway
     */
    public function getLogs(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $logs = $device->logs()->orderBy('created_at', 'desc')->limit(50)->get();
        return response()->json(['logs' => $logs->map(fn($l) => "[{$l->created_at->format('H:i:s')}] {$l->message}")]);
    }

    /**
     * Clear device logs
     */
    public function clearLogs(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $device->logs()->delete();
        return response()->json(['success' => true]);
    }
    /**
     * Test device webhook
     */
    public function testWebhook(Device $device)
    {
        if ($device->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($device->webhook_type === 'none') {
            return response()->json(['error' => 'Webhook is disabled'], 400);
        }

        if ($device->webhook_type === 'url' && !$device->webhook_url) {
            return response()->json(['error' => 'Webhook URL not configured'], 400);
        }

<<<<<<< HEAD
        if (in_array($device->webhook_type, ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai'])) {
            $column = $device->webhook_type . '_api_key';
            if (!$device->$column) {
                return response()->json(['error' => ucfirst($device->webhook_type) . ' API Key not configured'], 400);
            }
=======
        // Check if the selected AI provider has its API key configured
        $aiProviders = [
            'deepseek' => $device->deepseek_api_key,
            'gemini' => $device->gemini_api_key,
            'zepai' => $device->zepai_api_key,
            'chatgpt' => $device->chatgpt_api_key,
        ];

        if (isset($aiProviders[$device->webhook_type]) && !$aiProviders[$device->webhook_type]) {
            return response()->json(['error' => ucfirst($device->webhook_type) . ' API Key not configured'], 400);
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
        }

        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            $response = Http::timeout(10)->post("{$gatewayUrl}/test-webhook", [
                'device_id' => $device->id,
                'webhook_url' => $device->webhook_url,
                'webhook_type' => $device->webhook_type,
<<<<<<< HEAD
                'api_key' => $device->{$device->webhook_type . '_api_key'} ?? null,
=======
                'deepseek_api_key' => $device->deepseek_api_key,
                'gemini_api_key' => $device->gemini_api_key,
                'zepai_api_key' => $device->zepai_api_key,
                'chatgpt_api_key' => $device->chatgpt_api_key,
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                'app_url' => url('/'),
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gateway not available: ' . $e->getMessage()], 500);
        }
    }
}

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
        ]);

        $device = Device::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'status' => 'pending',
        ]);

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
            return response()->json(['logs' => ['Unauthorized']], 403);
        }

        try {
            $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));
            $response = Http::timeout(5)->get("{$gatewayUrl}/logs/{$device->id}");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['logs' => ['Gateway logs not available']]);
        }
    }
}

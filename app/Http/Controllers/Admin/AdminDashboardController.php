<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminDashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $totalClients = User::where('role', 'client')->count();
        $activeClients = User::where('role', 'client')->where('is_active', true)->count();
        $totalDevices = Device::count();
        $connectedDevices = Device::where('status', 'connected')->count();

        return view('admin.dashboard', compact(
            'totalClients',
            'activeClients',
            'totalDevices',
            'connectedDevices'
        ));
    }

    /**
     * Check WhatsApp gateway status (AJAX)
     */
    public function gatewayStatus()
    {
        $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));

        try {
            $response = Http::timeout(3)->get($gatewayUrl . '/health');
            if ($response->successful()) {
                return response()->json([
                    'online' => true,
                    'message' => 'Terhubung ke ' . $gatewayUrl,
                    'data' => $response->json()
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'online' => false,
                'message' => 'Gagal terhubung ke ' . $gatewayUrl . '. Pastikan Node.js berjalan.',
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'online' => false,
            'message' => 'Gateway merespon dengan error.'
        ]);
    }
}

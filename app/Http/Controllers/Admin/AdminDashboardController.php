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

        $forceHttps = Setting::getValue('force_https');

        if ($forceHttps === 'true') {
            $connectionMode = 'Forced';
            $connectionType = 'HTTPS';
        } elseif ($forceHttps === 'false') {
            $connectionMode = 'Forced';
            $connectionType = 'HTTP';
        } else {
            $connectionMode = env('APP_ENV') === 'local' ? 'Local' : 'Production';
            $connectionType = env('APP_ENV') === 'local' ? 'HTTP' : 'HTTPS';
        }

        return view('admin.dashboard', compact(
            'totalClients',
            'activeClients',
            'totalDevices',
            'connectedDevices',
            'connectionMode',
            'connectionType',
            'forceHttps'
        ));
    }

    /**
     * Update HTTPS setting (AJAX)
     */
    public function updateHttpsSetting(Request $request)
    {
        $request->validate([
            'force_https' => 'required|in:true,false,null'
        ]);

        $value = $request->force_https === 'null' ? null : $request->force_https;
        Setting::setValue('force_https', $value);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan koneksi berhasil diperbarui.'
        ]);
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
                $data = $response->json();
                $dnsStatus = $data['dns'] ?? 'N/A';
                return response()->json([
                    'online' => true,
                    'message' => "Terhubung ke {$gatewayUrl} (DNS: {$dnsStatus})",
                    'data' => $data
                ]);
            }

            // Jika status tidak 200 OK
            return response()->json([
                'online' => false,
                'message' => 'Gateway Error (' . $response->status() . '): ' . $response->body(),
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'online' => false,
                'message' => 'Tidak dapat menghubungi ' . $gatewayUrl . '. Pastikan port terbuka dan aplikasi berjalan.',
                'error' => $e->getMessage()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'online' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ]);
        }
    }
}

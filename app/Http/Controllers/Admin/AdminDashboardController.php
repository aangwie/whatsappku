<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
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

        // Get gateway status
        $gatewayStatus = $this->checkGatewayStatus();

        return view('admin.dashboard', compact(
            'totalClients',
            'activeClients',
            'totalDevices',
            'connectedDevices',
            'gatewayStatus'
        ));
    }

    /**
     * Check WhatsApp gateway status
     */
    protected function checkGatewayStatus(): array
    {
        try {
            $response = Http::timeout(5)->get('http://localhost:3123/health');
            if ($response->successful()) {
                return [
                    'online' => true,
                    'message' => 'Gateway is running'
                ];
            }
        } catch (\Exception $e) {
            // Gateway not reachable
        }

        return [
            'online' => false,
            'message' => 'Gateway is offline'
        ];
    }
}

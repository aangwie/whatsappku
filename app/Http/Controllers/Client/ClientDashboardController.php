<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Support\Facades\Http;

class ClientDashboardController extends Controller
{
    /**
     * Show client dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $devices = $user->devices()->orderBy('created_at', 'desc')->get();
        $connectedDevices = $devices->where('status', 'connected')->count();
        $totalMessages = $user->messages()->count();
        $sentMessages = $user->messages()->where('status', 'sent')->count();

        return view('client.dashboard', compact(
            'user',
            'devices',
            'connectedDevices',
            'totalMessages',
            'sentMessages'
        ));
    }
}

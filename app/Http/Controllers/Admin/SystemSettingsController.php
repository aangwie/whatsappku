<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SystemSettingsController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        $gatewayUrl = Setting::getValue('gateway_url', env('WHATSAPP_GATEWAY_URL', 'http://localhost:3123'));

        return view('admin.settings.index', compact('gatewayUrl'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'gateway_url' => 'required|url',
        ]);

        Setting::setValue('gateway_url', $validated['gateway_url']);

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}

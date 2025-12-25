<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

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

    /**
     * Link storage to public folder
     */
    public function linkStorage()
    {
        try {
            Artisan::call('storage:link');
            return back()->with('success', 'Storage link berhasil dibuat!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal membuat storage link: ' . $e->getMessage()]);
        }
    }

    /**
     * Update application favicon
     */
    public function updateFavicon(Request $request)
    {
        $request->validate([
            'favicon' => 'required|file|mimes:ico|max:1024',
        ]);

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            // Save as logo.ico in public disk (storage/app/public/)
            $file->storeAs('', 'logo.ico', 'public');

            return back()->with('success', 'Favicon berhasil diperbarui!');
        }

        return back()->withErrors(['favicon' => 'Gagal mengunggah favicon.']);
    }
}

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
        $autoDeleteHours = Setting::getValue('auto_delete_hours', 0);
        $whatsappCsNumber = Setting::getValue('whatsapp_cs_number');

        return view('admin.settings.index', compact('gatewayUrl', 'autoDeleteHours', 'whatsappCsNumber'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'gateway_url' => 'required|url',
            'auto_delete_hours' => 'required|integer|min:0',
            'whatsapp_cs_number' => 'nullable|string|max:20',
        ]);

        Setting::setValue('gateway_url', $validated['gateway_url']);
        Setting::setValue('auto_delete_hours', $validated['auto_delete_hours']);
        Setting::setValue('whatsapp_cs_number', $validated['whatsapp_cs_number']);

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
            'favicon' => 'required|image|mimes:png,jpg,jpeg|max:200',
        ]);

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');

            // Read file content and convert to base64
            $type = $file->getClientOriginalExtension();
            $data = file_get_contents($file->getRealPath());
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

            // Save to database
            Setting::setValue('favicon', $base64);

            return back()->with('success', 'Favicon berhasil diperbarui dan disimpan ke database!');
        }

        return back()->withErrors(['favicon' => 'Gagal mengunggah favicon.']);
    }
}

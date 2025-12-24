<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SmtpController extends Controller
{
    /**
     * Show SMTP settings
     */
    public function index()
    {
        $smtp = SmtpSetting::first() ?? new SmtpSetting();
        return view('admin.smtp.index', compact('smtp'));
    }

    /**
     * Update SMTP settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_username' => 'required|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'required|in:tls,ssl,none',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $smtp = SmtpSetting::first();

        if ($smtp) {
            // Keep old password if not provided
            if (empty($validated['mail_password'])) {
                unset($validated['mail_password']);
            }
            $smtp->update($validated);
        } else {
            $smtp = SmtpSetting::create($validated);
        }

        return back()->with('success', 'Pengaturan SMTP berhasil disimpan!');
    }

    /**
     * Test SMTP connection
     */
    public function test(Request $request)
    {
        $validated = $request->validate([
            'test_email' => 'required|email',
        ]);

        $smtp = SmtpSetting::first();

        if (!$smtp || !$smtp->is_active) {
            return back()->withErrors(['test_email' => 'SMTP belum dikonfigurasi atau tidak aktif.']);
        }

        try {
            // Apply SMTP settings
            $smtp->applyToConfig();

            // Send test email
            Mail::raw('Ini adalah email uji dari WhatsAppKu. Jika Anda menerima email ini, konfigurasi SMTP berhasil!', function ($message) use ($validated, $smtp) {
                $message->to($validated['test_email'])
                    ->subject('Test Email - WhatsAppKu');
            });

            return back()->with('success', 'Email uji berhasil dikirim ke ' . $validated['test_email']);
        } catch (\Exception $e) {
            return back()->withErrors(['test_email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }
}

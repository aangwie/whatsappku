<?php

namespace App\Http\Controllers;

use App\Models\SmtpSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Show forgot password form
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send reset password link
     */
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Check if SMTP is configured
        $smtp = SmtpSetting::getActive();
        if (!$smtp) {
            return back()->withErrors(['email' => 'Sistem email belum dikonfigurasi. Hubungi administrator.']);
        }

        // Generate reset token
        $token = Str::random(64);
        $user->forceFill([
            'remember_token' => Hash::make($token),
        ])->save();

        try {
            // Apply SMTP settings
            $smtp->applyToConfig();

            $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

            // Send reset email
            Mail::send([], [], function ($message) use ($user, $resetUrl, $smtp) {
                $message->to($user->email)
                    ->subject('Reset Kata Sandi - WhatsAppKu')
                    ->html("
                        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                            <h2 style='color: #22c55e;'>Reset Kata Sandi</h2>
                            <p>Halo {$user->name},</p>
                            <p>Kami menerima permintaan untuk mereset kata sandi akun Anda.</p>
                            <p>Klik tombol di bawah ini untuk mereset kata sandi:</p>
                            <p style='margin: 30px 0;'>
                                <a href='{$resetUrl}' style='background: #22c55e; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;'>Reset Kata Sandi</a>
                            </p>
                            <p>Atau salin link ini ke browser:</p>
                            <p style='word-break: break-all; color: #666;'>{$resetUrl}</p>
                            <p style='color: #999; font-size: 12px; margin-top: 30px;'>Jika Anda tidak meminta reset kata sandi, abaikan email ini.</p>
                            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                            <p style='color: #999; font-size: 12px;'>WhatsAppKu - WhatsApp Gateway SAAS</p>
                        </div>
                    ");
            });

            return back()->with('success', 'Link reset kata sandi telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * Show reset password form
     */
    public function showResetForm(Request $request, $token)
    {
        $email = $request->query('email');
        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Verify token
        if (!Hash::check($validated['token'], $user->remember_token)) {
            return back()->withErrors(['token' => 'Token reset tidak valid atau sudah kadaluarsa.']);
        }

        // Update password
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => null,
        ])->save();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil direset! Silakan login.');
    }
}

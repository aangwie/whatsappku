<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SmtpSetting;
use App\Mail\ActivationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone_number' => 'required|string|max:20|unique:users,phone_number',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $activation_token = Str::random(64);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'role' => 'client',
            'api_key' => User::generateApiKey(),
            'is_active' => false,
            'activation_token' => $activation_token,
        ]);

        try {
            // Check if SMTP is configured
            $smtp = SmtpSetting::getActive();
            if (!$smtp) {
                return back()->with('error', 'Gagal mengirim email aktivasi. Sistem email belum dikonfigurasi. Hubungi administrator.');
            }

            // Apply SMTP settings
            $smtp->applyToConfig();

            // Force forget mailers again just to be sure
            Mail::forgetMailers();

            Mail::mailer('smtp')->to($user->email)->send(new ActivationMail($user));
        } catch (\Exception $e) {
            // Log error for debugging
            \Illuminate\Support\Facades\Log::error('Mail Registration Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email aktivasi: ' . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan periksa email Anda untuk pesan aktivasi akun.');
    }

    /**
     * Handle account activation
     */
    public function activate($token)
    {
        $user = User::where('activation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Token aktivasi tidak valid.');
        }

        $user->is_active = true;
        $user->activation_token = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Akun Anda telah berhasil diaktifkan! Silakan login.');
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use App\Models\SmtpSetting;
use App\Models\Setting;
use Illuminate\Queue\SerializesModels;

class ActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $logoCid = null;

    /**
     * Create a new message instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $smtp = SmtpSetting::getActive();
        $fromAddress = $smtp ? $smtp->mail_from_address : config('mail.from.address');
        $fromName = $smtp ? $smtp->mail_from_name : config('mail.from.name');
        $appName = config('app.name');

        $mail = $this->from($fromAddress, $fromName)
            ->subject("Aktivasi Akun - {$appName}")
            ->markdown('emails.activation');

        // Embed logo if available
        $customLogo = Setting::getValue('favicon');
        if ($customLogo && preg_match('/^data:image\/(\w+);base64,(.+)$/', $customLogo, $matches)) {
            $extension = $matches[1];
            $data = base64_decode($matches[2]);

            // Create temp file for embedding
            $tempFile = tempnam(sys_get_temp_dir(), 'logo_') . '.' . $extension;
            file_put_contents($tempFile, $data);

            $this->logoCid = $mail->embed($tempFile);

            // Clean up temp file after sending (using destructor or register_shutdown_function)
            register_shutdown_function(function () use ($tempFile) {
                if (file_exists($tempFile)) {
                    @unlink($tempFile);
                }
            });
        }

        return $mail->with(['logoCid' => $this->logoCid]);
    }
}

<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public string $email;
    public string $otpCode;
    public string $resetUrl;
    public string $storeName;

    public function __construct(string $userName, string $email, string $otpCode, string $resetUrl)
    {
        $this->userName = $userName;
        $this->email = $email;
        $this->otpCode = $otpCode;
        $this->resetUrl = $resetUrl;
        $this->storeName = (string) Setting::getValue('store_name', 'Devina_Handmadeflowers');
    }

    public function build()
    {
        return $this->subject('Kode Verifikasi Reset Kata Sandi — ' . $this->storeName)
            ->view('emails.password-reset-code');
    }
}

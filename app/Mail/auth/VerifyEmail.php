<?php
namespace App\Mail\auth;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationUrl;  // ✅ Change to full URL

    public function __construct($verificationUrl)  // ✅ Accept full URL
    {
        $this->verificationUrl = $verificationUrl;
    }

    public function build()
    {
        return $this->subject('Verify your '.config('brand.name').' email')
                    ->view('emails.verify-email')
                    ->with([
                        'verificationUrl' => $this->verificationUrl  // ✅ Use directly
                    ]);
    }
}

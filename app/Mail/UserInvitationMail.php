<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $invitationUrl
    ) {
    }

    public function build()
    {
        return $this->subject('You are invited to '.config('brand.name'))
            ->view('emails.user-invitation');
    }
}

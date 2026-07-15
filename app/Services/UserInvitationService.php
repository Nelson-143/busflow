<?php

namespace App\Services;

use App\Mail\UserInvitationMail;
use App\Models\EmailVerification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserInvitationService
{
    public function send(User $user): void
    {
        $token = Str::random(64);

        EmailVerification::updateOrCreate(
            ['email' => $user->email],
            [
                'user_id' => $user->id,
                'token' => $token,
                'expires_at' => now()->addHours(48),
            ]
        );

        Mail::to($user->email)->send(new UserInvitationMail(
            user: $user,
            invitationUrl: route('invitation.setup', ['token' => $token])
        ));
    }
}

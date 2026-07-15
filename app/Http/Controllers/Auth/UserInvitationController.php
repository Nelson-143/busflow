<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserInvitationController extends Controller
{
    public function show(string $token): View|RedirectResponse
    {
        $verification = $this->verification($token);

        if (!$verification) {
            return redirect()->route('login')->withErrors(['email' => 'This invitation link is invalid or has expired. Ask your admin to resend it.']);
        }

        return view('auth.invitation-password', [
            'token' => $token,
            'email' => $verification->email,
            'user' => $verification->user,
        ]);
    }

    public function accept(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $verification = $this->verification($data['token']);

        if (!$verification) {
            return redirect()->route('login')->withErrors(['email' => 'This invitation link is invalid or has expired. Ask your admin to resend it.']);
        }

        $user = User::find($verification->user_id);

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'We could not find the user for this invitation.']);
        }

        $user->forceFill([
            'password_hash' => Hash::make($data['password']),
            'remember_token' => Str::random(60),
            'email_verified_at' => now(),
            'is_active' => true,
        ])->save();

        $verification->delete();
        if ($user->role === 'driver') {
            $user->driver?->update(['pwa_status' => 'active']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRouteFor($user->role))
            ->with('status', 'Welcome to '.config('brand.name').'. Your password is ready and your email is verified.');
    }

    private function verification(string $token): ?EmailVerification
    {
        return EmailVerification::with('user')
            ->where('token', $token)
            ->where('expires_at', '>', now())
            ->first();
    }

    private function dashboardRouteFor(string $role): string
    {
        return match ($role) {
            'super_admin' => 'backpack.dashboard',
            'company_admin' => 'company.dashboard',
            'dispatcher' => 'dispatcher.dashboard',
            'front_desk_clerk' => 'front-desk.dashboard',
            'warehouse_manager', 'loader' => 'warehouse.dashboard',
            'mechanic' => 'owner.maintenance.index',
            'customs_agent' => 'customs.dashboard',
            'accountant' => 'accountant.dashboard',
            'driver' => 'driver.dashboard',
            'b2b_client', 'b2c_customer', 'customer' => 'customer.portal',
            default => 'company.dashboard',
        };
    }
}

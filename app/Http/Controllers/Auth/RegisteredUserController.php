<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailVerification;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Mail\VerifyEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tenant_name' => ['required', 'string', 'max:255', 'unique:tenants,name'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ]);

        DB::beginTransaction();

        try {
            // 1. Create the tenant (account)
            $tenant = Tenant::create([
                'id' => (string) Str::uuid(),
                'name' => $request->tenant_name,
                'slug' => Str::slug($request->tenant_name),
                'subscription_plan' => 'flow_start',
                'subscription_status' => 'trialing',
                'trial_ends_at' => Carbon::now()->addDays(7),
                'grace_days' => 5,
                'is_active' => true,
                'settings' => [
                    'timezone' => 'Africa/Dar_es_Salaam',
                    'currency' => 'TZS',
                    'country' => 'TZ',
                    'tracking_branding' => [
                        'logo_url' => null,
                        'primary_color' => '#206bc4',
                        'company_name' => $request->tenant_name,
                    ],
                ],
            ]);

            Log::info('Tenant created', ['tenant_id' => $tenant->id, 'name' => $tenant->name]);

            // 2. Create the user (Company Admin)
            $user = User::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $tenant->id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password_hash' => Hash::make($request->password),
                'role' => 'company_admin',
                'is_active' => true,
            ]);

            Log::info('User created', ['user_id' => $user->id, 'role' => $user->role]);

            $token = Str::random(64);
            EmailVerification::updateOrCreate(
                ['email' => $user->email],
                [
                    'user_id' => $user->id,
                    'token' => $token,
                    'expires_at' => Carbon::now()->addHours(24),
                ]
            );

            try {
                Mail::to($user->email)->send(new VerifyEmail(
                    route('verification.verify', ['token' => $token])
                ));
                Log::info('Verification email sent', ['email' => $user->email]);
            } catch (\Throwable $e) {
                Log::error('Failed to send verification email', ['error' => $e->getMessage()]);
            }

            DB::commit();

            // 5. Log the user in
            Auth::login($user);

            // 6. Redirect to onboarding
            return redirect()->route('onboarding.welcome')
                ->with('status', 'Account created. We sent a verification link to your email address.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->except('password', 'password_confirmation'),
            ]);

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['error' => 'Registration failed. Please try again.']);
        }
    }

    /**
     * Show onboarding welcome page.
     */
    public function onboarding()
    {
        return view('auth.onboarding');
    }

    /**
     * Complete onboarding - add first vehicle.
     */
    public function completeOnboarding(Request $request)
    {
        $request->validate([
            'registration_number' => ['required', 'string', 'max:50'],
            'make' => ['required', 'string'],
            'model' => ['required', 'string'],
        ]);

        $user = Auth::user();

        // Create first vehicle
        $user->tenant->vehicles()->create([
            'id' => (string) Str::uuid(),
            'registration_number' => $request->registration_number,
            'type' => 'truck',
            'make' => $request->make,
            'model' => $request->model,
            'status' => 'available',
            'current_odometer_km' => 0,
        ]);

        // Mark onboarding as completed
        $user->tenant->update([
            'settings->onboarding_completed' => true,
        ]);

        return redirect()->route('company.dashboard')
            ->with('success', 'Welcome to '.config('brand.name').'! Your first vehicle has been added.');
    }
}

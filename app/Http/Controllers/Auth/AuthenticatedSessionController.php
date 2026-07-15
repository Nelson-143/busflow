<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // Set session lifetime based on role
        $sessionLifetimes = [
            'super_admin' => 480,      // 8 hours in minutes
            'company_admin' => 480,    // 8 hours
            'dispatcher' => 720,       // 12 hours
            'front_desk_clerk' => 480,
            'warehouse_manager' => 480,
            'mechanic' => 480,
            'customs_agent' => 480,
            'accountant' => 480,
            'driver' => 1440,          // 24 hours
            'loader' => 720,
            'b2b_client' => 43200,      // 30 days
            'b2c_customer' => 60,
            'customer' => 43200,
        ];

        session(['session_lifetime' => $sessionLifetimes[$user->role] ?? 480]);

        // Role-based redirect
        if ($user->role === 'super_admin') {
            return redirect()->route('backpack.dashboard');
        }

        return redirect()->route(match($user->role) {
            'company_admin' => 'company.dashboard',
            'dispatcher' => 'dispatcher.dashboard',
            'front_desk_clerk' => 'front-desk.dashboard',
            'warehouse_manager' => 'warehouse.dashboard',
            'mechanic' => 'owner.maintenance.index',
            'customs_agent' => 'customs.dashboard',
            'accountant' => 'accountant.dashboard',
            'driver' => 'driver.dashboard',
            'loader' => 'warehouse.dashboard',
            'b2b_client' => 'customer.portal',
            'b2c_customer' => 'customer.portal',
            'customer' => 'customer.portal',
            default => 'company.dashboard',
        });
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

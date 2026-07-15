<?php

namespace App\Http\Middleware;

use App\Support\SubscriptionLifecycle;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantSubscriptionAllowsOperation
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->user()?->tenant;

        if (!$tenant) {
            return $next($request);
        }

        $tenant = app(SubscriptionLifecycle::class)->refresh($tenant);

        if ($this->isAlwaysAllowed($request)) {
            return $next($request);
        }

        if ($tenant->subscription_status === 'suspended' && !$request->isMethodSafe()) {
            if ($request->expectsJson()) {
                abort(402, 'Subscription renewal is required. This account is currently read-only.');
            }

            return redirect()->route('subscriptions.index')
                ->with('error', 'Your account is in read-only mode. Renew your subscription to continue operations.');
        }

        return $next($request);
    }

    private function isAlwaysAllowed(Request $request): bool
    {
        return $request->routeIs(
            'subscriptions.*',
            'profile.*',
            'logout',
            'notifications.*',
            'role.dashboard',
            'tenant.dashboard'
        );
    }
}

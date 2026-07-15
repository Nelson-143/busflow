<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyAccess
{
    private const WORKSPACES = [
        'owner' => [
            'roles' => ['company_admin'],
            'permissions' => ['access_owner_workspace'],
        ],
        'dispatch' => [
            'roles' => ['company_admin', 'dispatcher'],
            'permissions' => ['access_dispatch_workspace', 'view_trips', 'assign_trips'],
        ],
        'front_desk' => [
            'roles' => ['company_admin', 'front_desk_clerk'],
            'permissions' => ['access_front_desk_workspace', 'create_waybills', 'scan_barcodes'],
        ],
        'finance' => [
            'roles' => ['company_admin', 'accountant'],
            'permissions' => ['access_finance_workspace', 'view_financial_reports', 'generate_invoices', 'record_payments'],
        ],
        'reports' => [
            'roles' => ['company_admin', 'dispatcher', 'front_desk_clerk', 'accountant'],
            'permissions' => ['access_reports', 'view_operational_reports', 'view_financial_reports', 'view_tco_reports'],
        ],
    ];

    public function handle(Request $request, Closure $next, string $workspace): Response
    {
        $user = $request->user();

        abort_unless($user && $user->tenant_id, 403);

        if ($user->role === 'super_admin') {
            return $next($request);
        }

        $user->loadMissing('teamProfile', 'roles');

        $rule = self::WORKSPACES[$workspace] ?? null;
        abort_unless($rule, 403);

        $hasTeamProfile = (bool) $user->teamProfile;
        $baseRoleAllowed = in_array($user->role, $rule['roles'], true);
        $permissionAllowed = $user->hasAnyPermission($rule['permissions']);

        if ($user->role === 'company_admin' && ! $hasTeamProfile && $baseRoleAllowed) {
            return $next($request);
        }

        if ($hasTeamProfile) {
            abort_unless($permissionAllowed, 403);

            return $next($request);
        }

        abort_unless($baseRoleAllowed || $permissionAllowed, 403);

        return $next($request);
    }
}

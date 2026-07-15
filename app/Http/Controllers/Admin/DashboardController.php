<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tenant;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vehicle;
use Backpack\CRUD\app\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RealRashid\SweetAlert\Facades\Alert;

class DashboardController extends AdminController
{
    public function setup(): void
    {
        $this->data['title'] = 'TruckFlow Admin';
    }

    public function index()
    {
        $this->data['title'] = 'Platform Overview';
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            'Platform Overview' => false,
        ];

        $this->data['platform'] = $this->getPlatformMetrics();
        $this->data['plans'] = $this->getPlanBreakdown();
        $this->data['growth'] = $this->getTenantGrowth();
        $this->data['expiringTenants'] = $this->getExpiringTenants();
        $this->data['system'] = $this->getSystemHealth();

        return view(backpack_view('dashboard'), $this->data);
    }

    private function getPlatformMetrics(): array
    {
        $planPrices = SubscriptionPlan::query()->pluck('monthly_price', 'key')->toArray() ?: [
            'flow_start' => 49000,
            'flow_scale' => 149000,
            'flow_core' => 399000,
            'flow_custom' => 0,
        ];

        $mrr = Tenant::query()
            ->where('is_active', true)
            ->get()
            ->sum(fn (Tenant $tenant) => $tenant->custom_monthly_price !== null
                ? (float) $tenant->custom_monthly_price
                : (float) ($planPrices[$tenant->subscription_plan] ?? 0));

        return [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('is_active', true)->count(),
            'trial_tenants' => Tenant::where('subscription_status', 'trialing')->count(),
            'total_users' => User::count(),
            'total_vehicles' => Vehicle::count(),
            'mrr' => $mrr,
        ];
    }

    private function getPlanBreakdown(): array
    {
        return Tenant::query()
            ->select('subscription_plan', DB::raw('count(*) as total'))
            ->groupBy('subscription_plan')
            ->orderBy('subscription_plan')
            ->pluck('total', 'subscription_plan')
            ->toArray();
    }

    private function getTenantGrowth(): array
    {
        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');
            $values[] = Tenant::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return compact('labels', 'values');
    }

    private function getExpiringTenants()
    {
        return Tenant::query()
            ->where('is_active', true)
            ->whereNotNull('subscription_expires_at')
            ->whereBetween('subscription_expires_at', [now(), now()->addDays(30)])
            ->orderBy('subscription_expires_at')
            ->limit(8)
            ->get(['id', 'name', 'slug', 'subscription_plan', 'subscription_expires_at']);
    }

    public function getSystemHealth(): array
    {
        return [
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'database' => $this->databaseIsConnected() ? 'Online' : 'Offline',
            'failed_logins_24h' => Schema::hasTable('failed_login_attempts')
                ? DB::table('failed_login_attempts')->where('created_at', '>=', now()->subDay())->count()
                : 0,
            'queue_jobs' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
            'failed_jobs' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
            'disk_free' => $this->diskFreeSpace(),
        ];
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');
        Alert::success('Cache cleared successfully')->flash();

        return back();
    }

    private function databaseIsConnected(): bool
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function diskFreeSpace(): string
    {
        $path = base_path();
        $bytes = @disk_free_space($path);

        if ($bytes === false) {
            return 'Not available';
        }

        return round($bytes / 1024 / 1024 / 1024, 2).' GB';
    }
}

<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::whereIn('key', ['free', 'starter', 'professional', 'enterprise'])
            ->update(['is_active' => false]);

        foreach ($this->plans() as $plan) {
            SubscriptionPlan::updateOrCreate(['key' => $plan['key']], $plan);
        }
    }

    private function plans(): array
    {
        return [
            [
                'key' => 'flow_start',
                'name' => 'Flow Start',
                'description' => 'Small fleet operations with owner, clerk, dispatcher, and driver workflows.',
                'monthly_price' => 49000,
                'annual_price' => 490000,
                'user_limit' => 8,
                'vehicle_limit' => 5,
                'features' => ['dashboard', 'front_desk', 'dispatch', 'driver_portal', 'basic_finance'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_scale',
                'name' => 'Flow Scale',
                'description' => 'Growing logistics companies with richer operations and reporting.',
                'monthly_price' => 149000,
                'annual_price' => 1490000,
                'user_limit' => 30,
                'vehicle_limit' => 25,
                'features' => ['dashboard', 'front_desk', 'dispatch', 'driver_portal', 'finance', 'warehouse', 'reports'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_core',
                'name' => 'Flow Core',
                'description' => 'Large fleet and multi-branch operations with support-led setup.',
                'monthly_price' => 399000,
                'annual_price' => 3990000,
                'user_limit' => null,
                'vehicle_limit' => null,
                'features' => ['*'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_custom',
                'name' => 'Flow Custom',
                'description' => 'Tenant-specific pricing, limits, and features mapped from the tenant account.',
                'monthly_price' => 0,
                'annual_price' => 0,
                'user_limit' => null,
                'vehicle_limit' => null,
                'features' => ['custom'],
                'is_active' => true,
            ],
        ];
    }
}

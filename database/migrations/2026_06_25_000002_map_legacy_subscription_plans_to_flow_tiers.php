<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE tenants MODIFY subscription_plan VARCHAR(100) DEFAULT 'flow_start'");

        DB::table('tenants')->whereIn('subscription_plan', ['free', 'starter'])->update(['subscription_plan' => 'flow_start']);
        DB::table('tenants')->where('subscription_plan', 'professional')->update(['subscription_plan' => 'flow_scale']);
        DB::table('tenants')->where('subscription_plan', 'enterprise')->update(['subscription_plan' => 'flow_core']);
    }

    public function down(): void
    {
        DB::table('tenants')->where('subscription_plan', 'flow_start')->update(['subscription_plan' => 'starter']);
        DB::table('tenants')->where('subscription_plan', 'flow_scale')->update(['subscription_plan' => 'professional']);
        DB::table('tenants')->where('subscription_plan', 'flow_core')->update(['subscription_plan' => 'enterprise']);

        DB::statement("ALTER TABLE tenants MODIFY subscription_plan VARCHAR(100) DEFAULT 'starter'");
    }
};

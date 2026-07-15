<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE tenants MODIFY subscription_plan VARCHAR(100) DEFAULT 'flow_start'");

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('subscription_status')->default('trialing')->after('subscription_plan');
            $table->string('billing_cycle')->default('monthly')->after('subscription_status');
            $table->unsignedSmallInteger('grace_days')->default(5)->after('billing_cycle');
            $table->timestamp('trial_ends_at')->nullable()->after('grace_days');
            $table->timestamp('grace_ends_at')->nullable()->after('trial_ends_at');
            $table->timestamp('suspended_at')->nullable()->after('subscription_expires_at');
            $table->string('custom_plan_name')->nullable()->after('suspended_at');
            $table->decimal('custom_monthly_price', 12, 2)->nullable()->after('custom_plan_name');
            $table->decimal('custom_annual_price', 12, 2)->nullable()->after('custom_monthly_price');
            $table->json('custom_plan_features')->nullable()->after('custom_annual_price');

            $table->index(['subscription_status', 'subscription_expires_at']);
            $table->index(['trial_ends_at', 'grace_ends_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['invoice_id']);
        });

        DB::statement('ALTER TABLE payments MODIFY invoice_id CHAR(36) NULL');

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('subscription_plan_id')->nullable()->after('invoice_id');
            $table->string('payment_type')->default('invoice')->after('subscription_plan_id');
            $table->string('billing_cycle')->nullable()->after('payment_type');
            $table->date('period_starts_at')->nullable()->after('billing_cycle');
            $table->date('period_ends_at')->nullable()->after('period_starts_at');
            $table->text('admin_notes')->nullable()->after('provider_payload');
            $table->uuid('recorded_by')->nullable()->after('admin_notes');

            $table->foreign('subscription_plan_id')->references('id')->on('subscription_plans')->nullOnDelete();
            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->index(['tenant_id', 'payment_type', 'status']);
            $table->index(['period_ends_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['subscription_plan_id']);
            $table->dropForeign(['invoice_id']);
            $table->dropIndex(['tenant_id', 'payment_type', 'status']);
            $table->dropIndex(['period_ends_at', 'status']);
            $table->dropColumn([
                'subscription_plan_id',
                'payment_type',
                'billing_cycle',
                'period_starts_at',
                'period_ends_at',
                'admin_notes',
                'recorded_by',
            ]);
        });

        DB::statement('ALTER TABLE payments MODIFY invoice_id CHAR(36) NOT NULL');

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('invoice_id')->references('id')->on('invoices');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropIndex(['subscription_status', 'subscription_expires_at']);
            $table->dropIndex(['trial_ends_at', 'grace_ends_at']);
            $table->dropColumn([
                'subscription_status',
                'billing_cycle',
                'grace_days',
                'trial_ends_at',
                'grace_ends_at',
                'suspended_at',
                'custom_plan_name',
                'custom_monthly_price',
                'custom_annual_price',
                'custom_plan_features',
            ]);
        });
    }
};

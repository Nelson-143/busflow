<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['invoices', 'payments', 'expenses', 'workshop_purchase_orders'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (! Schema::hasColumn($table, 'zoho_id')) {
                    $blueprint->string('zoho_id', 120)->nullable()->after('tenant_id');
                }
                if (! Schema::hasColumn($table, 'zoho_sync_status')) {
                    $blueprint->string('zoho_sync_status', 30)->nullable()->after('zoho_id');
                }
                if (! Schema::hasColumn($table, 'last_synced_at')) {
                    $blueprint->timestamp('last_synced_at')->nullable()->after('zoho_sync_status');
                }
                if (! Schema::hasColumn($table, 'sync_error')) {
                    $blueprint->text('sync_error')->nullable()->after('last_synced_at');
                }
            });

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (Schema::hasColumn($table, 'tenant_id') && Schema::hasColumn($table, 'zoho_sync_status')) {
                    $blueprint->index(['tenant_id', 'zoho_sync_status'], $table.'_tenant_zoho_status_idx');
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['invoices', 'payments', 'expenses', 'workshop_purchase_orders'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                if (Schema::hasColumn($table, 'tenant_id') && Schema::hasColumn($table, 'zoho_sync_status')) {
                    $blueprint->dropIndex($table.'_tenant_zoho_status_idx');
                }
            });

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                foreach (['zoho_id', 'zoho_sync_status', 'last_synced_at', 'sync_error'] as $column) {
                    if (Schema::hasColumn($table, $column)) {
                        $blueprint->dropColumn($column);
                    }
                }
            });
        }
    }
};

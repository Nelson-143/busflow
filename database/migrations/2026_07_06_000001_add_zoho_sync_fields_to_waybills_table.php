<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('waybills')) {
            return;
        }

        Schema::table('waybills', function (Blueprint $table) {
            if (! Schema::hasColumn('waybills', 'zoho_id')) {
                $table->string('zoho_id', 120)->nullable()->after('tenant_id');
            }
            if (! Schema::hasColumn('waybills', 'zoho_sync_status')) {
                $table->string('zoho_sync_status', 30)->nullable()->after('zoho_id');
            }
            if (! Schema::hasColumn('waybills', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('zoho_sync_status');
            }
            if (! Schema::hasColumn('waybills', 'sync_error')) {
                $table->text('sync_error')->nullable()->after('last_synced_at');
            }
        });

        Schema::table('waybills', function (Blueprint $table) {
            if (Schema::hasColumn('waybills', 'tenant_id') && Schema::hasColumn('waybills', 'zoho_sync_status')) {
                $table->index(['tenant_id', 'zoho_sync_status'], 'waybills_tenant_zoho_status_idx');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('waybills')) {
            return;
        }

        Schema::table('waybills', function (Blueprint $table) {
            if (Schema::hasColumn('waybills', 'tenant_id') && Schema::hasColumn('waybills', 'zoho_sync_status')) {
                $table->dropIndex('waybills_tenant_zoho_status_idx');
            }
        });

        Schema::table('waybills', function (Blueprint $table) {
            foreach (['zoho_id', 'zoho_sync_status', 'last_synced_at', 'sync_error'] as $column) {
                if (Schema::hasColumn('waybills', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

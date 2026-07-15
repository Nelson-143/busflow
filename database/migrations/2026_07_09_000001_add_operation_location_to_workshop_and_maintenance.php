<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'maintenance_logs' => 'checklist_template_key',
            'workshop_requests' => 'source_id',
            'spare_part_movements' => 'workshop_request_item_id',
            'workshop_purchase_orders' => 'supplier_address',
        ] as $tableName => $afterColumn) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'operation_location')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($afterColumn) {
                $table->string('operation_location', 120)->nullable()->after($afterColumn);
            });

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'tenant_id')) {
                    $table->index(['tenant_id', 'operation_location']);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['maintenance_logs', 'workshop_requests', 'spare_part_movements', 'workshop_purchase_orders'] as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'operation_location')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'tenant_id')) {
                    $table->dropIndex($tableName.'_tenant_id_operation_location_index');
                }
                $table->dropColumn('operation_location');
            });
        }
    }
};

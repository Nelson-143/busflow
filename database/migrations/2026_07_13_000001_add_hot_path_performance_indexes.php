<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        'expenses' => [
            'idx_exp_vehicle_date' => ['tenant_id', 'vehicle_id', 'expense_date'],
            'idx_exp_trip_status' => ['tenant_id', 'trip_id', 'status'],
            'idx_exp_maint' => ['tenant_id', 'maintenance_log_id'],
            'idx_exp_workshop' => ['tenant_id', 'workshop_request_id'],
            'idx_exp_created' => ['tenant_id', 'created_by'],
        ],
        'trips' => [
            'idx_trips_status_depart' => ['tenant_id', 'status', 'planned_departure'],
            'idx_trips_vehicle_status' => ['tenant_id', 'vehicle_id', 'status'],
            'idx_trips_driver_status' => ['tenant_id', 'driver_id', 'status'],
            'idx_trips_shipment' => ['tenant_id', 'shipment_order_id'],
        ],
        'consignments' => [
            'idx_cons_trip' => ['tenant_id', 'trip_id'],
            'idx_cons_dropoff' => ['tenant_id', 'dropoff_stop_id'],
            'idx_cons_shipment' => ['tenant_id', 'shipment_order_id'],
            'idx_cons_status' => ['tenant_id', 'status'],
            'idx_cons_tracking' => ['tenant_id', 'tracking_number'],
        ],
        'shipment_orders' => [
            'idx_ship_customer_created' => ['tenant_id', 'customer_id', 'created_at'],
            'idx_ship_payment' => ['tenant_id', 'payment_status'],
            'idx_ship_order' => ['tenant_id', 'order_number'],
        ],
        'trip_stops' => [
            'idx_stop_order' => ['tenant_id', 'trip_id', 'stop_order'],
            'idx_stop_status' => ['tenant_id', 'status'],
        ],
        'workshop_purchase_orders' => [
            'idx_wpo_request' => ['tenant_id', 'workshop_request_id'],
            'idx_wpo_supplier' => ['tenant_id', 'workshop_supplier_id'],
        ],
        'workshop_requests' => [
            'idx_wr_status_created' => ['tenant_id', 'status', 'created_at'],
            'idx_wr_vehicle_status' => ['tenant_id', 'vehicle_id', 'status'],
            'idx_wr_source' => ['tenant_id', 'source_type', 'source_id'],
        ],
        'spare_part_movements' => [
            'idx_spm_part_created' => ['tenant_id', 'spare_part_id', 'created_at'],
            'idx_spm_vehicle_created' => ['tenant_id', 'vehicle_id', 'created_at'],
            'idx_spm_maint' => ['tenant_id', 'maintenance_log_id'],
            'idx_spm_workshop' => ['tenant_id', 'workshop_request_id'],
        ],
        'maintenance_logs' => [
            'idx_ml_vehicle_status' => ['tenant_id', 'vehicle_id', 'status'],
            'idx_ml_status_sched' => ['tenant_id', 'status', 'scheduled_at'],
            'idx_ml_location' => ['tenant_id', 'operation_location'],
        ],
        'invoices' => [
            'idx_inv_status_due' => ['tenant_id', 'status', 'due_date'],
            'idx_inv_customer_created' => ['tenant_id', 'customer_id', 'created_at'],
            'idx_inv_shipment' => ['tenant_id', 'shipment_order_id'],
        ],
        'payments' => [
            'idx_pay_invoice_status' => ['tenant_id', 'invoice_id', 'status'],
            'idx_pay_status_paid' => ['tenant_id', 'status', 'paid_at'],
        ],
        'waybills' => [
            'idx_way_status_created' => ['tenant_id', 'status', 'created_at'],
            'idx_way_tenant_tracking' => ['tenant_id', 'tracking_number'],
            'idx_way_trip' => ['tenant_id', 'trip_id'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $schemaTable) use ($table, $indexes) {
                foreach ($indexes as $name => $columns) {
                    if (! $this->hasColumns($table, $columns) || $this->hasIndexWithPrefix($table, $columns)) {
                        continue;
                    }

                    $schemaTable->index($columns, $name);
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $schemaTable) use ($table, $indexes) {
                foreach (array_keys($indexes) as $name) {
                    if ($this->hasIndexName($table, $name)) {
                        $schemaTable->dropIndex($name);
                    }
                }
            });
        }
    }

    private function hasColumns(string $table, array $columns): bool
    {
        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return false;
            }
        }

        return true;
    }

    private function hasIndexWithPrefix(string $table, array $columns): bool
    {
        foreach ($this->indexesFor($table) as $indexColumns) {
            if (array_slice($indexColumns, 0, count($columns)) === $columns) {
                return true;
            }
        }

        return false;
    }

    private function hasIndexName(string $table, string $name): bool
    {
        try {
            return DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', $table)
                ->where('index_name', $name)
                ->exists();
        } catch (Throwable) {
            return false;
        }
    }

    private function indexesFor(string $table): array
    {
        try {
            return collect(DB::select('SHOW INDEX FROM `'.$table.'`'))
                ->groupBy('Key_name')
                ->map(fn ($rows) => collect($rows)->sortBy('Seq_in_index')->pluck('Column_name')->values()->all())
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }
};

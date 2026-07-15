<?php

namespace App\Console\Commands;

use App\Models\Consignment;
use App\Models\Expense;
use App\Models\ShipmentOrder;
use App\Models\Trip;
use App\Models\WorkshopPurchaseOrder;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AuditPerformance extends Command
{
    protected $signature = 'truckflow:audit-performance {--json : Output machine-readable JSON}';

    protected $description = 'Audit TruckFlow N+1 risk hotspots and missing database indexes.';

    public function handle(): int
    {
        $payload = [
            'n_plus_one_hotspots' => $this->relationHotspots(),
            'indexes' => $this->indexHealth(),
        ];

        if ($this->option('json')) {
            $this->line(json_encode($payload, JSON_PRETTY_PRINT));

            return self::SUCCESS;
        }

        $this->info('TruckFlow N+1 early-warning scan');
        $this->table(
            ['Model', 'Relation', 'Default eager load', 'Hits', 'Example file'],
            collect($payload['n_plus_one_hotspots'])->map(fn (array $row) => [
                $row['model'],
                $row['relation'],
                $row['default_eager_loaded'] ? 'yes' : 'review',
                $row['hits'],
                $row['first_hit'],
            ])->all()
        );

        $missing = collect($payload['indexes'])->where('status', 'missing')->values();

        $this->newLine();
        $this->info('TruckFlow database index scan');
        $this->table(
            ['Table', 'Expected columns', 'Status', 'Matched index'],
            collect($payload['indexes'])->map(fn (array $row) => [
                $row['table'],
                implode(' + ', $row['columns']),
                $row['status'],
                $row['matched_index'] ? implode(' + ', $row['matched_index']) : '-',
            ])->all()
        );

        $unavailable = collect($payload['indexes'])->first(fn (array $row) => str_starts_with($row['status'], 'unavailable'));

        if ($unavailable) {
            $this->warn('Database index scan could not complete because the database is unavailable.');
        } elseif ($missing->isNotEmpty()) {
            $this->warn($missing->count().' expected index path(s) are missing.');
            $this->line('Run pending migrations, then run this command again.');
        } else {
            $this->info('All expected hot-path indexes are present.');
        }

        return self::SUCCESS;
    }

    private function relationHotspots(): array
    {
        $models = [
            Expense::class => [
                'variables' => ['expense'],
                'relations' => ['tenant', 'createdBy', 'approvedBy', 'trip', 'vehicle', 'driver', 'maintenanceLog', 'workshopRequest'],
            ],
            Consignment::class => [
                'variables' => ['consignment'],
                'relations' => ['enterprise', 'pickupStop', 'dropoffStop', 'shipmentOrder', 'waybill', 'trip'],
            ],
            ShipmentOrder::class => [
                'variables' => ['shipmentOrder', 'shipment', 'booking'],
                'relations' => ['customer', 'trips', 'consignments', 'invoice'],
            ],
            Trip::class => [
                'variables' => ['trip'],
                'relations' => ['vehicle', 'driver', 'dispatcher', 'shipmentOrder', 'consignments', 'stops', 'expenses', 'proofOfDelivery'],
            ],
            WorkshopPurchaseOrder::class => [
                'variables' => ['purchaseOrder', 'po'],
                'relations' => ['creator', 'approver', 'receiver', 'supplier', 'items', 'workshopRequest'],
            ],
        ];

        $files = collect([
            resource_path('views'),
            app_path('Http/Controllers'),
        ])
            ->filter(fn (string $path) => File::exists($path))
            ->flatMap(fn (string $path) => File::allFiles($path));

        return collect($models)->flatMap(function (array $config, string $modelClass) use ($files) {
            $shortModel = class_basename($modelClass);
            $defaultLoads = $this->defaultEagerLoads($modelClass);
            $variables = $config['variables'];

            return collect($config['relations'])->map(function (string $relation) use ($files, $shortModel, $defaultLoads, $variables) {
                $hits = [];

                foreach ($files as $file) {
                    $path = $file->getPathname();
                    $relativePath = str_replace(base_path().DIRECTORY_SEPARATOR, '', $path);
                    $lines = @file($path) ?: [];

                    foreach ($lines as $lineNumber => $line) {
                        if ($this->lineUsesRelation($line, $variables, $relation)) {
                            $hits[] = $relativePath.':'.($lineNumber + 1);
                            break;
                        }
                    }
                }

                return [
                    'model' => $shortModel,
                    'relation' => $relation,
                    'default_eager_loaded' => in_array($relation, $defaultLoads, true)
                        || collect($defaultLoads)->contains(fn (string $load) => str_starts_with($load, $relation.'.')),
                    'hits' => count($hits),
                    'first_hit' => $hits[0] ?? '-',
                    'recommended' => count($hits) ? "Use with('{$relation}') / loadMissing('{$relation}') on list queries." : null,
                ];
            });
        })
            ->filter(fn (array $row) => $row['hits'] > 0)
            ->sortBy([['default_eager_loaded', 'asc'], ['hits', 'desc']])
            ->values()
            ->all();
    }

    private function lineUsesRelation(string $line, array $variables, string $relation): bool
    {
        foreach ($variables as $variable) {
            if (preg_match('/\$'.$variable.'(?:\?->|->)'.$relation.'\b/', $line)) {
                return true;
            }
        }

        return false;
    }

    private function defaultEagerLoads(string $modelClass): array
    {
        try {
            /** @var Model $model */
            $model = new $modelClass;

            return array_keys($model->getEagerLoads());
        } catch (\Throwable) {
            return [];
        }
    }

    private function indexHealth(): array
    {
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $exception) {
            return [[
                'table' => 'database',
                'columns' => ['connection'],
                'status' => 'unavailable: '.$exception->getMessage(),
                'matched_index' => null,
            ]];
        }

        return collect($this->expectedIndexes())->flatMap(function (array $expectations, string $table) {
            try {
                if (! Schema::hasTable($table)) {
                    return collect($expectations)->map(fn (array $columns) => [
                        'table' => $table,
                        'columns' => $columns,
                        'status' => 'missing_table',
                        'matched_index' => null,
                    ]);
                }

                $indexes = $this->indexesFor($table);

                return collect($expectations)
                    ->filter(fn (array $columns) => collect($columns)->every(fn (string $column) => Schema::hasColumn($table, $column)))
                    ->map(function (array $columns) use ($table, $indexes) {
                        $matched = collect($indexes)->first(fn (array $indexColumns) => array_slice($indexColumns, 0, count($columns)) === $columns);

                        return [
                            'table' => $table,
                            'columns' => $columns,
                            'status' => $matched ? 'ok' : 'missing',
                            'matched_index' => $matched,
                        ];
                    });
            } catch (\Throwable $exception) {
                return [[
                    'table' => $table,
                    'columns' => ['inspection'],
                    'status' => 'unavailable: '.$exception->getMessage(),
                    'matched_index' => null,
                ]];
            }
        })->values()->all();
    }

    private function expectedIndexes(): array
    {
        return [
            'expenses' => [
                ['tenant_id', 'status'],
                ['tenant_id', 'vehicle_id', 'expense_date'],
                ['tenant_id', 'trip_id', 'status'],
                ['tenant_id', 'maintenance_log_id'],
                ['tenant_id', 'workshop_request_id'],
                ['tenant_id', 'created_by'],
            ],
            'trips' => [
                ['tenant_id', 'status', 'planned_departure'],
                ['tenant_id', 'vehicle_id', 'status'],
                ['tenant_id', 'driver_id', 'status'],
                ['tenant_id', 'shipment_order_id'],
            ],
            'consignments' => [
                ['tenant_id', 'trip_id'],
                ['tenant_id', 'dropoff_stop_id'],
                ['tenant_id', 'shipment_order_id'],
                ['tenant_id', 'status'],
                ['tenant_id', 'tracking_number'],
            ],
            'shipment_orders' => [
                ['tenant_id', 'customer_id', 'created_at'],
                ['tenant_id', 'quote_status'],
                ['tenant_id', 'payment_status'],
                ['tenant_id', 'order_number'],
            ],
            'trip_stops' => [
                ['tenant_id', 'trip_id', 'stop_order'],
                ['tenant_id', 'status'],
            ],
            'workshop_purchase_orders' => [
                ['tenant_id', 'status', 'created_at'],
                ['tenant_id', 'workshop_request_id'],
                ['tenant_id', 'workshop_supplier_id'],
            ],
            'workshop_requests' => [
                ['tenant_id', 'status', 'created_at'],
                ['tenant_id', 'vehicle_id', 'status'],
                ['tenant_id', 'source_type', 'source_id'],
            ],
            'spare_part_movements' => [
                ['tenant_id', 'spare_part_id', 'created_at'],
                ['tenant_id', 'vehicle_id', 'created_at'],
                ['tenant_id', 'maintenance_log_id'],
                ['tenant_id', 'workshop_request_id'],
            ],
            'maintenance_logs' => [
                ['tenant_id', 'vehicle_id', 'status'],
                ['tenant_id', 'status', 'scheduled_at'],
                ['tenant_id', 'operation_location'],
            ],
            'invoices' => [
                ['tenant_id', 'status', 'due_date'],
                ['tenant_id', 'customer_id', 'created_at'],
                ['tenant_id', 'shipment_order_id'],
            ],
            'payments' => [
                ['tenant_id', 'invoice_id', 'status'],
                ['tenant_id', 'status', 'paid_at'],
            ],
            'waybills' => [
                ['tenant_id', 'status', 'created_at'],
                ['tenant_id', 'tracking_number'],
                ['tenant_id', 'trip_id'],
            ],
        ];
    }

    private function indexesFor(string $table): array
    {
        try {
            return collect(DB::select('SHOW INDEX FROM `'.$table.'`'))
                ->groupBy('Key_name')
                ->map(fn ($rows) => collect($rows)->sortBy('Seq_in_index')->pluck('Column_name')->values()->all())
                ->values()
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }
}

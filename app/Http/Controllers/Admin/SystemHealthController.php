<?php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\AdminController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class SystemHealthController extends AdminController
{
    private const RETENTION_POLICIES = [
        'tracking_otps' => ['label' => 'OTP logs', 'days' => 7, 'date_column' => 'created_at'],
        'gps_tracking_logs' => ['label' => 'GPS logs', 'days' => 30, 'date_column' => 'recorded_at'],
        'activity_log' => ['label' => 'Activity logs', 'days' => 90, 'date_column' => 'created_at'],
        'trip_status_history' => ['label' => 'Trip tracking events', 'days' => 365, 'date_column' => 'created_at'],
        'waybill_status_history' => ['label' => 'Waybill tracking events', 'days' => 365, 'date_column' => 'created_at'],
    ];

    private const INDEX_EXPECTATIONS = [
        'waybills' => [
            ['tenant_id', 'status'],
            ['tenant_id', 'created_at'],
            ['tracking_number'],
            ['barcode'],
        ],
        'shipment_orders' => [
            ['tenant_id', 'quote_status'],
            ['order_number'],
            ['customer_id', 'created_at'],
        ],
        'trips' => [
            ['tenant_id', 'status'],
            ['vehicle_id', 'status'],
            ['driver_id', 'status'],
            ['trip_number'],
        ],
        'consignments' => [
            ['tenant_id', 'trip_id', 'cargo_owner_type'],
            ['tenant_id', 'status'],
            ['tenant_id', 'dropoff_stop_id'],
            ['tracking_number'],
        ],
        'expenses' => [
            ['tenant_id', 'status'],
            ['tenant_id', 'vehicle_id'],
            ['tenant_id', 'source_role'],
        ],
        'gps_tracking_logs' => [
            ['trip_id', 'recorded_at'],
            ['vehicle_id', 'recorded_at'],
        ],
    ];

    public function overview(): View
    {
        $this->setupPage('System Health');

        return view('admin.system-health.overview', [
            'summary' => $this->summary(),
            'cleanupPolicies' => $this->cleanupPolicies(),
            'missingIndexes' => collect($this->indexHealthData())->where('status', 'missing')->values(),
        ]);
    }

    public function redis(): View
    {
        $this->setupPage('Redis Monitor');

        return view('admin.system-health.redis', [
            'redis' => $this->redisHealth(),
        ]);
    }

    public function failedJobs(): View
    {
        $this->setupPage('Failed Jobs');

        $jobs = Schema::hasTable('failed_jobs')
            ? DB::table('failed_jobs')->latest('failed_at')->paginate(15)
            : collect();

        return view('admin.system-health.failed-jobs', [
            'jobs' => $jobs,
            'hasTable' => Schema::hasTable('failed_jobs'),
        ]);
    }

    public function retryFailedJob(int $id): RedirectResponse
    {
        abort_unless(Schema::hasTable('failed_jobs'), 404);

        $job = DB::table('failed_jobs')->where('id', $id)->first();
        abort_unless($job, 404);

        Artisan::call('queue:retry', ['id' => [$job->uuid]]);
        Alert::success('Failed job sent back to the queue.')->flash();

        return back();
    }

    public function deleteFailedJob(int $id): RedirectResponse
    {
        abort_unless(Schema::hasTable('failed_jobs'), 404);

        DB::table('failed_jobs')->where('id', $id)->delete();
        Alert::success('Failed job deleted.')->flash();

        return back();
    }

    public function cleanup(): View
    {
        $this->setupPage('Cleanup Policies');

        return view('admin.system-health.cleanup', [
            'policies' => $this->cleanupPolicies(),
        ]);
    }

    public function runCleanup(?string $table = null): RedirectResponse
    {
        $policies = self::RETENTION_POLICIES;
        abort_if($table && ! isset($policies[$table]), 404);

        $targets = $table ? [$table => $policies[$table]] : $policies;
        $deleted = 0;

        foreach ($targets as $tableName => $policy) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, $policy['date_column'])) {
                continue;
            }

            $deleted += DB::table($tableName)
                ->where($policy['date_column'], '<', now()->subDays($policy['days']))
                ->delete();
        }

        Alert::success(number_format($deleted).' old records cleaned.')->flash();

        return back();
    }

    public function indexHealth(): View
    {
        $this->setupPage('DB Index Health');

        return view('admin.system-health.index-health', [
            'indexes' => $this->indexHealthData(),
        ]);
    }

    private function setupPage(string $title): void
    {
        $this->data['title'] = $title;
        $this->data['breadcrumbs'] = [
            trans('backpack::crud.admin') => backpack_url('dashboard'),
            'System Health' => backpack_url('system-health'),
            $title => false,
        ];
    }

    private function summary(): array
    {
        $redis = $this->redisHealth();

        return [
            'redis_connected' => $redis['connected'],
            'queue_connection' => config('queue.default'),
            'queue_backlog' => $this->tableCount('jobs'),
            'failed_jobs' => $this->tableCount('failed_jobs'),
            'horizon_installed' => class_exists(\Laravel\Horizon\Horizon::class),
            'horizon_route' => Route::has('horizon.index') ? url('/horizon') : url('/horizon'),
            'database_size' => $this->databaseSize(),
            'old_records' => collect($this->cleanupPolicies())->sum('pending_cleanup'),
            'missing_indexes' => collect($this->indexHealthData())->where('status', 'missing')->count(),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
        ];
    }

    private function redisHealth(): array
    {
        try {
            $connection = Redis::connection();
            $pong = $connection->ping();
            $info = method_exists($connection->client(), 'info') ? $connection->client()->info() : [];

            return [
                'connected' => true,
                'ping' => is_string($pong) ? $pong : 'PONG',
                'memory_used' => $info['used_memory_human'] ?? 'Not reported',
                'connected_clients' => $info['connected_clients'] ?? 'Not reported',
                'cache_hits' => $info['keyspace_hits'] ?? 0,
                'cache_misses' => $info['keyspace_misses'] ?? 0,
                'error' => null,
            ];
        } catch (\Throwable $exception) {
            return [
                'connected' => false,
                'ping' => 'Failed',
                'memory_used' => 'Unavailable',
                'connected_clients' => 'Unavailable',
                'cache_hits' => 0,
                'cache_misses' => 0,
                'error' => $exception->getMessage(),
            ];
        }
    }

    private function cleanupPolicies(): array
    {
        return collect(self::RETENTION_POLICIES)->map(function (array $policy, string $table) {
            $exists = Schema::hasTable($table);
            $hasColumn = $exists && Schema::hasColumn($table, $policy['date_column']);

            return $policy + [
                'table' => $table,
                'exists' => $exists,
                'pending_cleanup' => $hasColumn
                    ? DB::table($table)->where($policy['date_column'], '<', now()->subDays($policy['days']))->count()
                    : 0,
                'total_records' => $exists ? DB::table($table)->count() : 0,
            ];
        })->values()->all();
    }

    private function indexHealthData(): array
    {
        return collect(self::INDEX_EXPECTATIONS)->flatMap(function (array $expectations, string $table) {
            if (! Schema::hasTable($table)) {
                return collect($expectations)->map(fn (array $columns) => [
                    'table' => $table,
                    'columns' => implode(' + ', $columns),
                    'status' => 'missing_table',
                    'matched_index' => null,
                ]);
            }

            $indexes = $this->indexesFor($table);

            return collect($expectations)->map(function (array $columns) use ($table, $indexes) {
                $matched = collect($indexes)->first(fn (array $indexColumns) => array_slice($indexColumns, 0, count($columns)) === $columns);

                return [
                    'table' => $table,
                    'columns' => implode(' + ', $columns),
                    'status' => $matched ? 'ok' : 'missing',
                    'matched_index' => $matched ? implode(' + ', $matched) : null,
                ];
            });
        })->values()->all();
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

    private function tableCount(string $table): int
    {
        return Schema::hasTable($table) ? DB::table($table)->count() : 0;
    }

    private function databaseSize(): string
    {
        try {
            $database = DB::getDatabaseName();
            $size = DB::selectOne(
                'SELECT SUM(data_length + index_length) AS bytes FROM information_schema.tables WHERE table_schema = ?',
                [$database]
            );
            $bytes = (float) ($size->bytes ?? 0);

            return $bytes > 0 ? round($bytes / 1024 / 1024, 2).' MB' : 'Not reported';
        } catch (\Throwable) {
            return 'Unavailable';
        }
    }
}

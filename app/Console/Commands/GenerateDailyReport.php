<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class GenerateDailyReport extends Command
{
    protected $signature = 'reports:generate-daily';

    protected $description = 'Generate a daily TruckFlow operations summary.';

    public function handle(): int
    {
        $date = now()->subDay()->toDateString();

        if (!Schema::hasTable('tenants')) {
            $this->warn('No tenants table found. TruckFlow daily report skipped.');

            return self::SUCCESS;
        }

        DB::table('tenants')
            ->select('id', 'name')
            ->orderBy('name')
            ->chunk(100, function ($tenants) use ($date) {
                foreach ($tenants as $tenant) {
                    $summary = [
                        'tenant_id' => $tenant->id,
                        'tenant_name' => $tenant->name,
                        'date' => $date,
                        'invoice_revenue' => $this->sumForDate('invoices', 'total_amount', $tenant->id, $date, 'issue_date'),
                        'waybill_revenue' => $this->sumForDate('waybills', 'amount', $tenant->id, $date, 'received_at'),
                        'expenses' => $this->sumForDate('expenses', 'amount', $tenant->id, $date, 'expense_date'),
                        'trips_created' => $this->countForDate('trips', $tenant->id, $date),
                        'waybills_created' => $this->countForDate('waybills', $tenant->id, $date),
                        'invoices_created' => $this->countForDate('invoices', $tenant->id, $date),
                    ];

                    $summary['revenue'] = $summary['invoice_revenue'] + $summary['waybill_revenue'];
                    $summary['profit'] = $summary['revenue'] - $summary['expenses'];

                    Log::info('TruckFlow daily report summary.', $summary);
                }
            });

        $this->info("TruckFlow daily report summary for {$date} generated.");

        return self::SUCCESS;
    }

    private function sumForDate(string $table, string $column, string $tenantId, string $date, string $dateColumn): float
    {
        if (!$this->hasTenantColumn($table) || !Schema::hasColumn($table, $column)) {
            return 0;
        }

        $query = DB::table($table)->where('tenant_id', $tenantId);

        if (Schema::hasColumn($table, $dateColumn)) {
            $query->whereDate($dateColumn, $date);
        }

        return (float) $query->sum($column);
    }

    private function countForDate(string $table, string $tenantId, string $date): int
    {
        if (!$this->hasTenantColumn($table)) {
            return 0;
        }

        $query = DB::table($table)->where('tenant_id', $tenantId);

        if (Schema::hasColumn($table, 'created_at')) {
            $query->whereDate('created_at', $date);
        }

        return (int) $query->count();
    }

    private function hasTenantColumn(string $table): bool
    {
        return Schema::hasTable($table) && Schema::hasColumn($table, 'tenant_id');
    }
}

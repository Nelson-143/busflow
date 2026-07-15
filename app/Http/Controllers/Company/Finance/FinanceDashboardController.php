<?php

namespace App\Http\Controllers\Company\Finance;

use App\Http\Controllers\Controller;
use App\Models\DriverAdvance;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\MaintenanceLog;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Models\Waybill;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class FinanceDashboardController extends Controller
{
    public function __invoke(): View
    {
        $tenantId = $this->tenantId();
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $labels = $months->map(fn (Carbon $month) => $month->format('M Y'))->values();

        $b2bRevenue = $this->monthlyTotals(Payment::where('tenant_id', $tenantId)->operationalRevenue()->completed(), 'paid_at', 'amount', $months);
        $b2cRevenue = $this->monthlyTotals(Waybill::where('tenant_id', $tenantId)->whereIn('payment_status', ['paid', 'credit']), 'created_at', 'amount', $months);
        $driverExpenses = $this->monthlyTotals(Expense::where('tenant_id', $tenantId)->whereIn('status', ['approved', 'reimbursed']), 'expense_date', 'amount', $months);
        $maintenanceCosts = $this->monthlyTotals(MaintenanceLog::where('tenant_id', $tenantId)->where('status', 'completed'), 'completed_at', 'total_cost', $months);

        $currentRevenue = $b2bRevenue->last() + $b2cRevenue->last();
        $currentExpenses = $driverExpenses->last() + $maintenanceCosts->last();

        $expenseBreakdown = Expense::where('tenant_id', $tenantId)
            ->whereIn('status', ['approved', 'reimbursed'])
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->selectRaw('category, sum(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        $paymentMix = Waybill::where('tenant_id', $tenantId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('payment_method, sum(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $aging = [
            'current' => $this->invoiceAging($tenantId, 0, 0),
            '1-30' => $this->invoiceAging($tenantId, 1, 30),
            '31-60' => $this->invoiceAging($tenantId, 31, 60),
            '60+' => $this->invoiceAging($tenantId, 61, null),
        ];

        $vehicleCosts = Vehicle::where('tenant_id', $tenantId)
            ->withSum(['maintenanceLogs as maintenance_total' => fn ($query) => $query->where('status', 'completed')], 'total_cost')
            ->withSum(['trips as fuel_total'], 'fuel_consumed_liters')
            ->orderByDesc('maintenance_total')
            ->limit(8)
            ->get();

        return view('company.finance.dashboard', [
            'currency' => auth()->user()->tenant->settings['currency'] ?? 'TZS',
            'summary' => [
                'revenue' => $currentRevenue,
                'expenses' => $currentExpenses,
                'profit' => $currentRevenue - $currentExpenses,
                'outstanding' => Invoice::where('tenant_id', $tenantId)->whereNotIn('status', ['paid', 'cancelled', 'written_off'])->sum('total_amount'),
                'overdue' => Invoice::where('tenant_id', $tenantId)->whereNotIn('status', ['paid', 'cancelled', 'written_off'])->where('due_date', '<', today())->sum('total_amount'),
                'pending_expenses' => Expense::where('tenant_id', $tenantId)->where('status', 'pending')->sum('amount'),
                'unreconciled_advances' => DriverAdvance::where('tenant_id', $tenantId)->unreconciled()->get()->sum(fn ($advance) => $advance->remaining_balance),
            ],
            'charts' => [
                'labels' => $labels,
                'b2bRevenue' => $b2bRevenue,
                'b2cRevenue' => $b2cRevenue,
                'driverExpenses' => $driverExpenses,
                'maintenanceCosts' => $maintenanceCosts,
                'profit' => $b2bRevenue->zip($b2cRevenue, $driverExpenses, $maintenanceCosts)
                    ->map(fn ($values) => ($values[0] + $values[1]) - ($values[2] + $values[3]))
                    ->values(),
                'expenseLabels' => $expenseBreakdown->keys()->map(fn ($label) => ucfirst(str_replace('_', ' ', $label)))->values(),
                'expenseData' => $expenseBreakdown->values()->map(fn ($value) => (float) $value)->values(),
                'paymentLabels' => $paymentMix->keys()->map(fn ($label) => ucfirst(str_replace('_', ' ', $label)))->values(),
                'paymentData' => $paymentMix->values()->map(fn ($value) => (float) $value)->values(),
                'agingLabels' => collect(array_keys($aging)),
                'agingData' => collect(array_values($aging)),
                'vehicleLabels' => $vehicleCosts->pluck('registration_number')->values(),
                'vehicleCostData' => $vehicleCosts->map(fn ($vehicle) => (float) ($vehicle->maintenance_total ?? 0))->values(),
                'vehicleFuelData' => $vehicleCosts->map(fn ($vehicle) => (float) ($vehicle->fuel_total ?? 0))->values(),
            ],
            'overdueInvoices' => Invoice::with('customer')
                ->where('tenant_id', $tenantId)
                ->whereNotIn('status', ['paid', 'cancelled', 'written_off'])
                ->where('due_date', '<', today())
                ->orderBy('due_date')
                ->limit(8)
                ->get(),
            'pendingExpenses' => Expense::with(['tenant', 'trip', 'driver', 'createdBy', 'approvedBy'])
                ->where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->latest()
                ->limit(8)
                ->get(),
            'advances' => DriverAdvance::with(['driver', 'trip'])
                ->where('tenant_id', $tenantId)
                ->unreconciled()
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    private function monthlyTotals($query, string $dateColumn, string $amountColumn, Collection $months): Collection
    {
        return $months->map(function (Carbon $month) use ($query, $dateColumn, $amountColumn) {
            return (float) (clone $query)
                ->whereYear($dateColumn, $month->year)
                ->whereMonth($dateColumn, $month->month)
                ->sum($amountColumn);
        })->values();
    }

    private function invoiceAging(string $tenantId, int $fromDays, ?int $toDays): float
    {
        $query = Invoice::where('tenant_id', $tenantId)->whereNotIn('status', ['paid', 'cancelled', 'written_off']);
        if ($fromDays === 0 && $toDays === 0) {
            return (float) $query->where('due_date', '>=', today())->sum('total_amount');
        }
        $query->where('due_date', '<=', today()->subDays($fromDays));
        if ($toDays !== null) {
            $query->where('due_date', '>=', today()->subDays($toDays));
        }

        return (float) $query->sum('total_amount');
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }
}

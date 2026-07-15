<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Consignment;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InventoryItem;
use App\Models\MaintenanceLog;
use App\Models\ParcelManifest;
use App\Models\Payment;
use App\Models\ShipmentOrder;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Warehouse;
use App\Models\Waybill;
use Carbon\Carbon;
use Illuminate\View\View;

class CompanyOwnerDashboardController extends Controller
{
    public function __invoke(): View
    {
        $tenant = auth()->user()->tenant;

        $stats = [
            'vehicles' => Vehicle::where('tenant_id', $tenant->id)->count(),
            'available_vehicles' => Vehicle::where('tenant_id', $tenant->id)->where('status', 'available')->count(),
            'drivers' => Driver::where('tenant_id', $tenant->id)->count(),
            'active_drivers' => Driver::where('tenant_id', $tenant->id)->where('status', 'active')->count(),
            'customers' => Customer::where('tenant_id', $tenant->id)->count(),
            'shipments' => ShipmentOrder::where('tenant_id', $tenant->id)->count(),
            'active_trips' => Trip::where('tenant_id', $tenant->id)
                ->whereNotIn('status', ['delivered', 'completed', 'cancelled'])
                ->count(),
            'border_trips' => Trip::where('tenant_id', $tenant->id)->where('status', 'at_border')->count(),
            'open_invoices' => Invoice::where('tenant_id', $tenant->id)->where('status', '!=', 'paid')->count(),
            'team_members' => User::where('tenant_id', $tenant->id)->where('is_active', true)->count(),
            'warehouses' => Warehouse::where('tenant_id', $tenant->id)->count(),
            'inventory_items' => InventoryItem::where('tenant_id', $tenant->id)->count(),
            'pending_enterprise_shipments' => ShipmentOrder::where('tenant_id', $tenant->id)->whereDoesntHave('trips')->count(),
            'ready_individual_waybills' => Waybill::where('tenant_id', $tenant->id)->where('status', 'received')->count(),
            'dispatchable_manifests' => ParcelManifest::where('tenant_id', $tenant->id)->where('status', 'closed')->whereNull('trip_id')->count(),
            'active_consignments' => Consignment::where('tenant_id', $tenant->id)->whereNotIn('status', ['delivered', 'cancelled'])->count(),
        ];

        $recentTrips = Trip::with(['vehicle', 'driver', 'shipmentOrder.customer'])
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->limit(5)
            ->get();

        $recentShipments = ShipmentOrder::with('customer')
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->limit(5)
            ->get();

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $vehiclePerformance = Vehicle::with([
                'trips' => fn ($query) => $query
                    ->where('tenant_id', $tenant->id)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->with(['waybills', 'shipmentOrder']),
            ])
            ->where('tenant_id', $tenant->id)
            ->orderBy('registration_number')
            ->get()
            ->map(function (Vehicle $vehicle) {
                $revenue = $vehicle->trips->sum(function (Trip $trip) {
                    $waybillRevenue = $trip->waybills->sum(fn (Waybill $waybill) => (float) $waybill->amount);
                    $shipmentRevenue = $trip->shipmentOrder
                        ? (float) ($trip->shipmentOrder->final_amount ?? $trip->shipmentOrder->quoted_amount ?? 0)
                        : 0;

                    return $waybillRevenue + $shipmentRevenue;
                });

                return [
                    'vehicle' => $vehicle,
                    'revenue' => $revenue,
                    'trips' => $vehicle->trips->count(),
                    'active_trips' => $vehicle->trips->whereNotIn('status', ['delivered', 'completed', 'cancelled'])->count(),
                    'distance' => $vehicle->trips->sum(fn (Trip $trip) => (float) ($trip->actual_distance_km ?: $trip->route_distance_km ?: 0)),
                ];
            })
            ->sortByDesc('revenue')
            ->take(6)
            ->values();

        $routeLanes = Waybill::where('tenant_id', $tenant->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->get()
            ->groupBy(fn (Waybill $waybill) => trim($waybill->origin_location).' to '.trim($waybill->destination_location))
            ->map(fn ($waybills, $lane) => [
                'lane' => $lane,
                'waybills' => $waybills->count(),
                'revenue' => $waybills->sum(fn (Waybill $waybill) => (float) $waybill->amount),
                'weight' => $waybills->sum(fn (Waybill $waybill) => (float) $waybill->weight_kg),
            ])
            ->sortByDesc('waybills')
            ->take(5)
            ->values();

        $setup = [
            'company_profile' => true,
            'first_vehicle' => $stats['vehicles'] > 0,
            'first_driver' => $stats['drivers'] > 0,
            'first_customer' => $stats['customers'] > 0,
            'first_shipment' => $stats['shipments'] > 0,
        ];

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $financialCharts = [
            'labels' => $months->map(fn (Carbon $month) => $month->format('M'))->values(),
            'b2bRevenue' => $months->map(fn (Carbon $month) => (float) Payment::where('tenant_id', $tenant->id)->operationalRevenue()->completed()->whereYear('paid_at', $month->year)->whereMonth('paid_at', $month->month)->sum('amount'))->values(),
            'b2cRevenue' => $months->map(fn (Carbon $month) => (float) Waybill::where('tenant_id', $tenant->id)->whereIn('payment_status', ['paid', 'credit'])->whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->sum('amount'))->values(),
            'expenses' => $months->map(fn (Carbon $month) => (float) Expense::where('tenant_id', $tenant->id)->whereIn('status', ['approved', 'reimbursed'])->whereYear('expense_date', $month->year)->whereMonth('expense_date', $month->month)->sum('amount')
                + (float) MaintenanceLog::where('tenant_id', $tenant->id)->where('status', 'completed')->whereYear('completed_at', $month->year)->whereMonth('completed_at', $month->month)->sum('total_cost'))->values(),
            'fleetLabels' => Vehicle::where('tenant_id', $tenant->id)->orderBy('registration_number')->limit(8)->pluck('registration_number')->values(),
            'fleetStatusLabels' => ['Available', 'In use', 'Maintenance', 'Retired'],
            'fleetStatusData' => [
                Vehicle::where('tenant_id', $tenant->id)->where('status', 'available')->count(),
                Vehicle::where('tenant_id', $tenant->id)->where('status', 'in_use')->count(),
                Vehicle::where('tenant_id', $tenant->id)->where('status', 'maintenance')->count(),
                Vehicle::where('tenant_id', $tenant->id)->where('status', 'retired')->count(),
            ],
        ];

        $financialSummary = [
            'revenue' => $financialCharts['b2bRevenue']->last() + $financialCharts['b2cRevenue']->last(),
            'expenses' => $financialCharts['expenses']->last(),
            'profit' => ($financialCharts['b2bRevenue']->last() + $financialCharts['b2cRevenue']->last()) - $financialCharts['expenses']->last(),
            'overdue' => Invoice::where('tenant_id', $tenant->id)->whereNotIn('status', ['paid', 'cancelled', 'written_off'])->where('due_date', '<', today())->sum('total_amount'),
        ];

        return view('dashboard', compact('tenant', 'stats', 'recentTrips', 'recentShipments', 'setup', 'financialCharts', 'financialSummary', 'vehiclePerformance', 'routeLanes'));
    }
}

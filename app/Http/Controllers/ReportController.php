<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const REPORT_FOCUSES = ['executive', 'vehicle', 'trip', 'fuel', 'maintenance', 'cargo', 'driver'];

    public function index(Request $request)
    {
        return view('reports.index', [
            'truckflowReports' => $this->getTruckFlowReportPanel($request),
            'reportHub' => true,
            'reportFocus' => 'executive',
        ]);
    }

    public function show(Request $request, string $focus)
    {
        abort_unless(in_array($focus, self::REPORT_FOCUSES, true), 404);

        $request->merge(['focus' => $focus]);

        return view('reports.show', [
            'truckflowReports' => $this->getTruckFlowReportPanel($request),
            'reportHub' => false,
            'reportFocus' => $focus,
        ]);
    }

    public function generate(Request $request)
    {
        return redirect()
            ->route('reports.show', ['focus' => $request->input('focus', 'executive')] + $request->only(['start_date', 'end_date']))
            ->with('success', 'TruckFlow report panel refreshed.');
    }

    public function generateDailyReport()
    {
        return redirect()
            ->route('reports.show', ['focus' => 'executive', 'start_date' => now()->toDateString(), 'end_date' => now()->toDateString()])
            ->with('success', 'Daily TruckFlow report is ready.');
    }

    public function calculateBalanceSheet(Request $request)
    {
        return redirect()
            ->route('reports.show', ['focus' => $request->input('focus', 'executive')] + $request->only(['start_date', 'end_date']))
            ->with('success', 'Financial summaries are now handled inside the TruckFlow reports panel.');
    }

    public function markRecommendationRead($id)
    {
        return back()->with('success', 'TruckFlow reports no longer use inventory recommendations.');
    }

    public function exportPDF(Request $request)
    {
        return redirect()
            ->route('reports.show', ['focus' => $request->input('focus', 'executive')] + $request->only(['start_date', 'end_date']))
            ->with('success', 'Use Print on the reports panel to save a PDF.');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $report = $this->getTruckFlowReportPanel($request);
        $focus = $request->input('focus', 'executive');
        $reportKey = $request->input('report', $focus);
        $filename = 'truckflow-'.$reportKey.'-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($report, $focus, $reportKey) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['TruckFlow '.ucwords(str_replace('-', ' ', $reportKey))]);
            fputcsv($handle, ['Period', $report['start_date'].' to '.$report['end_date']]);
            fputcsv($handle, []);

            if ($focus === 'vehicle' && in_array($reportKey, ['vehicle-profitability', 'profitability-report'], true)) {
                fputcsv($handle, ['Vehicle', 'Type', 'Trips', 'Revenue', 'Fuel', 'Maintenance', 'Tyres', 'Other Expenses', 'Total Expenses', 'Profit/Loss', 'Cost per KM']);

                foreach ($report['vehicles'] as $vehicle) {
                    fputcsv($handle, [
                        $vehicle['name'],
                        $vehicle['type'],
                        $vehicle['trips'],
                        $vehicle['revenue'],
                        $vehicle['fuel_cost'],
                        $vehicle['maintenance_cost'],
                        $vehicle['tyre_cost'],
                        $vehicle['other_expenses'] ?? 0,
                        $vehicle['expenses'],
                        $vehicle['profit'],
                        $vehicle['cost_per_km'],
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Vehicle expense lines']);
                fputcsv($handle, ['Date', 'Category', 'Vehicle', 'Trip', 'Status', 'Amount', 'Description']);
                foreach ($report['expense_breakdown'] as $row) {
                    fputcsv($handle, [$row['expense_date'], $row['category'], $row['vehicle'], $row['trip_number'], $row['status'], $row['amount'], $row['description']]);
                }
            } elseif ($focus === 'vehicle') {
                fputcsv($handle, ['Vehicle', 'Type', 'Trips', 'Fuel', 'Maintenance', 'Tyres', 'Total Expenses', 'Cost per KM']);

                foreach ($report['vehicles'] as $vehicle) {
                    fputcsv($handle, [
                        $vehicle['name'],
                        $vehicle['type'],
                        $vehicle['trips'],
                        $vehicle['fuel_cost'],
                        $vehicle['maintenance_cost'],
                        $vehicle['tyre_cost'],
                        $vehicle['expenses'],
                        $vehicle['cost_per_km'],
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Vehicle expense lines']);
                fputcsv($handle, ['Date', 'Category', 'Vehicle', 'Trip', 'Status', 'Amount', 'Description']);
                foreach ($report['expense_breakdown'] as $row) {
                    fputcsv($handle, [$row['expense_date'], $row['category'], $row['vehicle'], $row['trip_number'], $row['status'], $row['amount'], $row['description']]);
                }
            } elseif ($focus === 'trip') {
                fputcsv($handle, ['Trip', 'Route', 'Status', 'Fuel', 'Allowance', 'Repair', 'Expenses', 'Distance', 'Profit per KM']);

                foreach ($report['trips'] as $trip) {
                    fputcsv($handle, [$trip['number'], $trip['route'], $trip['status'], $trip['fuel_cost'], $trip['driver_allowance'], $trip['repair_cost'], $trip['expenses'], $trip['distance'], $trip['profit_per_km']]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Trip stop breakdown']);
                fputcsv($handle, ['Trip', 'Order', 'Location', 'Type', 'Status', 'Planned', 'Actual', 'Completed']);
                foreach ($report['trip_stops'] as $row) {
                    fputcsv($handle, [$row['trip_number'], $row['stop_order'], $row['location'], $row['stop_type'], $row['status'], $row['planned_arrival_at'], $row['actual_arrival_at'], $row['completed_at']]);
                }
            } elseif ($focus === 'fuel') {
                fputcsv($handle, ['Vehicle / Station', 'Fuel Cost']);

                foreach ($report['fuel'] as $row) {
                    fputcsv($handle, [$row->label, $row->total]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Expense line breakdown']);
                fputcsv($handle, ['Date', 'Category', 'Vehicle', 'Trip', 'Status', 'Amount', 'Description']);
                foreach ($report['expense_breakdown'] as $row) {
                    fputcsv($handle, [$row['expense_date'], $row['category'], $row['vehicle'], $row['trip_number'], $row['status'], $row['amount'], $row['description']]);
                }
            } elseif ($focus === 'maintenance') {
                if ($reportKey === 'compliance-report') {
                    fputcsv($handle, ['Owner Type', 'Owner', 'Document', 'Expiry Date', 'Status', 'Days Remaining']);

                    foreach ($report['compliance'] as $row) {
                        fputcsv($handle, [$row['owner_type'], $row['owner_name'], $row['type'], $row['expiry_date'], $row['status'], $row['days_remaining']]);
                    }
                } else {
                    fputcsv($handle, ['Vehicle', 'Status', 'Next Service', 'Cost', 'Overdue']);

                    foreach ($report['maintenance'] as $row) {
                        fputcsv($handle, [$row['vehicle'], $row['status'], $row['next_service'], $row['cost'], $row['overdue'] ? 'Yes' : 'No']);
                    }

                    fputcsv($handle, []);
                    fputcsv($handle, ['Maintenance job breakdown']);
                    fputcsv($handle, ['Vehicle', 'Service', 'Status', 'Scheduled', 'Labour', 'Parts', 'Total']);
                    foreach ($report['maintenance_breakdown'] as $row) {
                        fputcsv($handle, [$row['vehicle'], $row['service_type'], $row['status'], $row['scheduled_at'], $row['labor_cost'], $row['parts_cost'], $row['total_cost']]);
                    }

                    if (in_array($reportKey, ['workshop-report', 'purchase-orders'], true)) {
                        fputcsv($handle, []);
                        fputcsv($handle, ['Purchase orders']);
                        fputcsv($handle, ['PO', 'Supplier', 'Status', 'Subtotal', 'Tax', 'Total', 'Created', 'Received']);
                        foreach ($report['purchase_orders'] as $row) {
                            fputcsv($handle, [$row['po_number'], $row['supplier_name'], $row['status'], $row['subtotal'], $row['tax_amount'], $row['total_amount'], $row['created_at'], $row['received_at']]);
                        }

                        fputcsv($handle, []);
                        fputcsv($handle, ['Purchase order items']);
                        fputcsv($handle, ['PO', 'Supplier', 'Item', 'Part No.', 'Status', 'Ordered', 'Received', 'Unit Cost', 'Total']);
                        foreach ($report['purchase_order_items'] as $row) {
                            fputcsv($handle, [$row['po_number'], $row['supplier_name'], $row['item_name'], $row['part_number'], $row['status'], $row['quantity_ordered'], $row['quantity_received'], $row['unit_cost'], $row['total_cost']]);
                        }
                    }
                }
            } elseif ($focus === 'driver') {
                fputcsv($handle, ['Driver', 'Trips', 'Status', 'Incidents', 'Fuel', 'Expenses']);

                foreach ($report['drivers'] as $driver) {
                    fputcsv($handle, [$driver['name'], $driver['trips'], $driver['status'], $driver['incidents'], $driver['fuel_cost'], $driver['expenses']]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Driver expense lines']);
                fputcsv($handle, ['Date', 'Driver', 'Category', 'Trip', 'Status', 'Amount']);
                foreach ($report['driver_expenses'] as $row) {
                    fputcsv($handle, [$row['expense_date'], $row['driver'], $row['category'], $row['trip_number'], $row['status'], $row['amount']]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Incident lines']);
                fputcsv($handle, ['Reported', 'Type', 'Driver', 'Trip', 'Status', 'Message']);
                foreach ($report['incidents'] as $row) {
                    fputcsv($handle, [$row['reported_at'], $row['incident_type'], $row['driver'], $row['trip_number'], $row['status'], $row['message']]);
                }
            } elseif ($focus === 'cargo') {
                fputcsv($handle, ['Flow', 'Created', 'Delivered', 'Pending']);

                foreach ($report['cargo'] as $row) {
                    fputcsv($handle, [$row['label'], $row['created'], $row['delivered'], $row['pending']]);
                }
                fputcsv($handle, []);
                fputcsv($handle, ['Cargo line breakdown']);
                fputcsv($handle, ['Consignment', 'Type', 'Customer', 'Destination', 'Trip', 'Status', 'Weight KG', 'Units', 'Charge']);
                foreach ($report['cargo_breakdown'] as $row) {
                    fputcsv($handle, [$row['consignment_number'], $row['cargo_owner_type'], $row['customer_name'], $row['destination'], $row['trip_number'], $row['status'], $row['weight_kg'], $row['quantity_units'], $row['freight_charge']]);
                }
            } else {
                fputcsv($handle, ['KPI', 'Value']);

                foreach ($report['kpis'] as $label => $value) {
                    fputcsv($handle, [ucwords(str_replace('_', ' ', $label)), $value]);
                }

                fputcsv($handle, []);
                fputcsv($handle, ['Revenue source breakdown']);
                fputcsv($handle, ['Date', 'Source', 'Reference', 'Customer', 'Status', 'Amount']);
                foreach ($report['revenue_breakdown'] as $row) {
                    fputcsv($handle, [$row['report_date'], $row['source'], $row['reference'], $row['customer'], $row['status'], $row['amount']]);
                }
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function getTruckFlowReportPanel(Request $request): array
    {
        $tenant = auth()->user()?->tenant;
        $tenantId = $tenant?->id;
        $currency = $tenant?->settings['currency'] ?? 'TZS';
        $startDate = Carbon::parse($request->input('start_date', now()->startOfMonth()->toDateString()))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date', now()->toDateString()))->endOfDay();
        $vehicleFilter = $request->input('vehicle_id');
        $statusFilter = $request->input('status');
        $stationFilter = $request->input('station');

        if (!$tenantId) {
            return $this->emptyTruckFlowReportPanel($currency, $startDate, $endDate);
        }

        $revenue = $this->tableSum('invoices', 'total_amount', $tenantId, $startDate, $endDate, 'issue_date')
            + $this->tableSum('waybills', 'amount', $tenantId, $startDate, $endDate, 'received_at', fn ($query) => $this->applyStationFilter($query, 'waybills', $stationFilter));
        $expenses = $stationFilter
            ? $this->stationFilteredExpenseSum($tenantId, $startDate, $endDate, $stationFilter)
            : $this->tableSum('expenses', 'amount', $tenantId, $startDate, $endDate, 'expense_date');
        $fuelCost = $stationFilter
            ? $this->stationFilteredExpenseSum($tenantId, $startDate, $endDate, $stationFilter, 'fuel')
            : $this->tableSum('expenses', 'amount', $tenantId, $startDate, $endDate, 'expense_date', function ($query) {
            if ($this->hasColumn('expenses', 'category')) {
                $query->where('category', 'fuel');
            }
        });

        $activeTrips = $this->tableCount('trips', $tenantId, function ($query) use ($stationFilter) {
            if ($this->hasColumn('trips', 'status')) {
                $query->whereNotIn('status', ['delivered', 'completed', 'cancelled']);
            }
            $this->applyStationFilter($query, 'trips', $stationFilter);
        });
        $availableVehicles = $this->tableCount('vehicles', $tenantId, function ($query) use ($stationFilter) {
            if ($this->hasColumn('vehicles', 'status')) {
                $query->where('status', 'available');
            }
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        });
        $maintenanceVehicles = $this->tableCount('vehicles', $tenantId, function ($query) use ($stationFilter) {
            if ($this->hasColumn('vehicles', 'status')) {
                $query->whereIn('status', ['maintenance', 'out_of_service']);
            }
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        });
        $overdueInvoices = $this->tableCount('invoices', $tenantId, function ($query) {
            if ($this->hasColumn('invoices', 'status')) {
                $query->where('status', '!=', 'paid');
            }

            if ($this->hasColumn('invoices', 'due_date')) {
                $query->whereDate('due_date', '<', now()->toDateString());
            }
        });
        $cargoDelivered = $this->countByStatuses('waybills', $tenantId, ['delivered', 'completed', 'picked_up'], $startDate, $endDate, 'received_at', $stationFilter);
        $pendingPickups = $this->countByStatuses('waybills', $tenantId, ['ready_for_pickup', 'arrived', 'pending_pickup'], $startDate, $endDate, 'received_at', $stationFilter);
        $openIncidents = $this->countByStatuses('trip_exception_reports', $tenantId, ['open', 'reported', 'pending'], $startDate, $endDate);
        $overdueServices = $this->overdueServiceCount($tenantId);

        $labels = collect(range(5, 0))->map(fn ($monthsAgo) => now()->subMonths($monthsAgo)->format('M'))->values();
        $revenueTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($tenantId) {
            $month = now()->subMonths($monthsAgo);

            return $this->tableSum('invoices', 'total_amount', $tenantId, $month->copy()->startOfMonth(), $month->copy()->endOfMonth(), 'issue_date')
                + $this->tableSum('waybills', 'amount', $tenantId, $month->copy()->startOfMonth(), $month->copy()->endOfMonth(), 'received_at');
        })->values();
        $expenseTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($tenantId) {
            $month = now()->subMonths($monthsAgo);

            return $this->tableSum('expenses', 'amount', $tenantId, $month->copy()->startOfMonth(), $month->copy()->endOfMonth(), 'expense_date');
        })->values();

        return [
            'currency' => $currency,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'filters' => [
                'vehicle_id' => $vehicleFilter,
                'status' => $statusFilter,
                'station' => $stationFilter,
                'vehicles' => $this->vehicleFilterRows($tenantId),
                'stations' => $this->stationFilterRows(),
            ],
            'kpis' => [
                'revenue' => $revenue,
                'expenses' => $expenses,
                'profit' => $revenue - $expenses,
                'active_trips' => $activeTrips,
                'available_vehicles' => $availableVehicles,
                'maintenance_vehicles' => $maintenanceVehicles,
                'fuel_cost' => $fuelCost,
                'overdue_invoices' => $overdueInvoices,
                'cargo_delivered' => $cargoDelivered,
                'pending_pickups' => $pendingPickups,
                'open_incidents' => $openIncidents,
                'overdue_services' => $overdueServices,
            ],
            'charts' => [
                'labels' => $labels,
                'revenue' => $revenueTrend,
                'expenses' => $expenseTrend,
                'fleet_status' => [
                    'available' => $availableVehicles,
                    'active' => $this->activeVehicleCount($tenantId),
                    'maintenance' => $maintenanceVehicles,
                ],
                'expense_categories' => $this->expenseCategoryRows($tenantId, $startDate, $endDate),
                'vehicle_profit' => $this->vehicleProfitChartRows($tenantId, $startDate, $endDate),
                'cargo_status' => $this->statusRows('waybills', $tenantId, $startDate, $endDate, 'received_at'),
            ],
            'vehicles' => $this->vehicleProfitRows($tenantId, $startDate, $endDate, $vehicleFilter, $statusFilter, $stationFilter),
            'trips' => $this->tripProfitRows($tenantId, $startDate, $endDate, $vehicleFilter, $statusFilter, $stationFilter),
            'revenue_breakdown' => $this->revenueBreakdownRows($tenantId, $startDate, $endDate, $stationFilter),
            'trip_stops' => $this->tripStopRows($tenantId, $startDate, $endDate, $vehicleFilter, $statusFilter, $stationFilter),
            'drivers' => $this->driverRows($tenantId, $startDate, $endDate),
            'driver_expenses' => $this->driverExpenseRows($tenantId, $startDate, $endDate),
            'incidents' => $this->incidentRows($tenantId, $startDate, $endDate),
            'fuel' => $this->fuelRows($tenantId, $startDate, $endDate, $stationFilter),
            'maintenance' => $this->maintenanceRows($tenantId, $startDate, $endDate),
            'maintenance_breakdown' => $this->maintenanceBreakdownRows($tenantId, $startDate, $endDate, $vehicleFilter, $stationFilter),
            'purchase_orders' => $this->purchaseOrderRows($tenantId, $startDate, $endDate),
            'purchase_order_items' => $this->purchaseOrderItemRows($tenantId, $startDate, $endDate),
            'part_inventory' => $this->partInventoryRows($tenantId),
            'part_movements' => $this->partMovementRows($tenantId, $startDate, $endDate, $vehicleFilter, $stationFilter),
            'installed_parts' => $this->installedPartRows($tenantId, $startDate, $endDate, $vehicleFilter, $stationFilter),
            'workshop_requests' => $this->workshopRequestRows($tenantId, $startDate, $endDate, $vehicleFilter, $stationFilter),
            'expense_breakdown' => $this->expenseBreakdownRows($tenantId, $startDate, $endDate, $vehicleFilter, $stationFilter),
            'cargo' => $this->cargoRows($tenantId, $startDate, $endDate, $stationFilter),
            'cargo_breakdown' => $this->cargoBreakdownRows($tenantId, $startDate, $endDate, $stationFilter),
            'utilization' => $this->utilizationRows($tenantId),
            'compliance' => $this->complianceRows($tenantId),
            'insights' => $this->reportInsights($tenantId, $startDate, $endDate, $currency, $revenue, $expenses, $fuelCost, $openIncidents, $overdueServices),
        ];
    }

    private function emptyTruckFlowReportPanel(string $currency, Carbon $startDate, Carbon $endDate): array
    {
        return [
            'currency' => $currency,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'filters' => ['vehicle_id' => null, 'status' => null, 'station' => null, 'vehicles' => collect(), 'stations' => collect()],
            'kpis' => [
                'revenue' => 0,
                'expenses' => 0,
                'profit' => 0,
                'active_trips' => 0,
                'available_vehicles' => 0,
                'maintenance_vehicles' => 0,
                'fuel_cost' => 0,
                'overdue_invoices' => 0,
                'cargo_delivered' => 0,
                'pending_pickups' => 0,
                'open_incidents' => 0,
                'overdue_services' => 0,
            ],
            'charts' => [
                'labels' => collect(),
                'revenue' => collect(),
                'expenses' => collect(),
                'fleet_status' => ['available' => 0, 'active' => 0, 'maintenance' => 0],
                'expense_categories' => collect(),
                'vehicle_profit' => collect(),
                'cargo_status' => collect(),
            ],
            'vehicles' => collect(),
            'trips' => collect(),
            'revenue_breakdown' => collect(),
            'trip_stops' => collect(),
            'drivers' => collect(),
            'driver_expenses' => collect(),
            'incidents' => collect(),
            'fuel' => collect(),
            'maintenance' => collect(),
            'maintenance_breakdown' => collect(),
            'purchase_orders' => collect(),
            'purchase_order_items' => collect(),
            'part_inventory' => collect(),
            'part_movements' => collect(),
            'installed_parts' => collect(),
            'workshop_requests' => collect(),
            'expense_breakdown' => collect(),
            'cargo' => collect(),
            'cargo_breakdown' => collect(),
            'utilization' => collect(),
            'compliance' => collect(),
            'insights' => collect(),
        ];
    }

    private function reportInsights(string $tenantId, Carbon $startDate, Carbon $endDate, string $currency, float $revenue, float $expenses, float $fuelCost, int $openIncidents, int $overdueServices)
    {
        $insights = collect();
        $profit = $revenue - $expenses;
        $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

        $insights->push([
            'tone' => $profit >= 0 ? 'success' : 'danger',
            'label' => 'Profitability',
            'title' => $profit >= 0 ? 'Business is profitable in this period' : 'Business is running at a loss',
            'body' => $currency.' '.number_format(abs($profit)).' '.($profit >= 0 ? 'net profit' : 'net loss').' with '.number_format($profitMargin, 1).'% margin.',
            'url' => route('reports.show', ['focus' => 'vehicle', 'report' => 'vehicle-profitability', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
        ]);

        if ($expenses > 0) {
            $fuelShare = ($fuelCost / $expenses) * 100;
            $insights->push([
                'tone' => $fuelShare >= 45 ? 'warning' : 'info',
                'label' => 'Fuel control',
                'title' => 'Fuel is '.number_format($fuelShare, 1).'% of total expenses',
                'body' => $fuelShare >= 45 ? 'Fuel is taking a large share of operating cost. Review vehicle and station lines.' : 'Fuel share is visible for the selected period. Open the fuel report for the source rows.',
                'url' => route('reports.show', ['focus' => 'fuel', 'report' => 'fuel-report', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
            ]);
        }

        $topExpense = $this->expenseCategoryRows($tenantId, $startDate, $endDate)->first();
        if ($topExpense) {
            $insights->push([
                'tone' => 'info',
                'label' => 'Expense source',
                'title' => ucwords(str_replace('_', ' ', $topExpense->label)).' is the highest expense category',
                'body' => $currency.' '.number_format((float) $topExpense->total).' recorded in this category. Open expense control for line items.',
                'url' => route('reports.show', ['focus' => 'fuel', 'report' => 'expense-control', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
            ]);
        }

        $topVehicle = $this->vehicleProfitRows($tenantId, $startDate, $endDate)->sortByDesc('profit')->first();
        if ($topVehicle) {
            $insights->push([
                'tone' => ((float) $topVehicle['profit']) >= 0 ? 'success' : 'danger',
                'label' => 'Vehicle P&L',
                'title' => $topVehicle['name'].' is the leading vehicle by profit',
                'body' => 'Profit / loss: '.$currency.' '.number_format((float) $topVehicle['profit']).'. Click through for full vehicle P&L.',
                'url' => route('reports.show', ['focus' => 'vehicle', 'report' => 'vehicle-profitability', 'vehicle_id' => $topVehicle['id'], 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
            ]);
        }

        if ($openIncidents > 0) {
            $insights->push([
                'tone' => 'danger',
                'label' => 'Risk',
                'title' => number_format($openIncidents).' open incident'.($openIncidents === 1 ? '' : 's').' need review',
                'body' => 'Open incident lines show the driver, trip and message behind each risk item.',
                'url' => route('reports.show', ['focus' => 'driver', 'report' => 'incident-report', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
            ]);
        }

        if ($overdueServices > 0) {
            $insights->push([
                'tone' => 'warning',
                'label' => 'Maintenance',
                'title' => number_format($overdueServices).' vehicle'.($overdueServices === 1 ? ' has' : 's have').' overdue service',
                'body' => 'Review maintenance and compliance before assigning these vehicles to new trips.',
                'url' => route('reports.show', ['focus' => 'maintenance', 'report' => 'overdue-service', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]),
            ]);
        }

        return $insights->take(6)->values();
    }

    private function tableSum(string $table, string $column, string $tenantId, Carbon $startDate, Carbon $endDate, string $dateColumn = 'created_at', ?callable $callback = null): float
    {
        if (!$this->hasTenantTable($table) || !$this->hasColumn($table, $column)) {
            return 0;
        }

        $query = DB::table($table)->where('tenant_id', $tenantId);

        if ($this->hasColumn($table, $dateColumn)) {
            $query->whereBetween($dateColumn, [$startDate, $endDate]);
        }

        if ($callback) {
            $callback($query);
        }

        return (float) $query->sum($column);
    }

    private function tableCount(string $table, string $tenantId, ?callable $callback = null): int
    {
        if (!$this->hasTenantTable($table)) {
            return 0;
        }

        $query = DB::table($table)->where('tenant_id', $tenantId);

        if ($callback) {
            $callback($query);
        }

        return (int) $query->count();
    }

    private function activeVehicleCount(string $tenantId): int
    {
        return $this->tableCount('vehicles', $tenantId, function ($query) {
            if ($this->hasColumn('vehicles', 'status')) {
                $query->whereIn('status', ['in_use', 'active']);
            }
        });
    }

    private function vehicleFilterRows(string $tenantId)
    {
        if (!$this->hasTenantTable('vehicles')) {
            return collect();
        }

        $labelExpression = $this->hasColumn('vehicles', 'registration_number')
            ? 'registration_number'
            : ($this->hasColumn('vehicles', 'name') ? 'name' : 'id');

        return DB::table('vehicles')
            ->where('tenant_id', $tenantId)
            ->select('id', DB::raw("{$labelExpression} as label"))
            ->orderBy('label')
            ->get();
    }

    private function stationFilterRows()
    {
        return collect(auth()->user()?->tenant?->settings['operating_stations'] ?? [])
            ->filter(fn ($station) => ($station['is_active'] ?? true) && filled($station['name'] ?? null))
            ->map(fn ($station) => [
                'name' => $station['name'],
                'label' => $station['name'].(!empty($station['code']) ? ' · '.$station['code'] : ''),
            ])
            ->values();
    }

    private function applyStationFilter($query, string $table, ?string $station): void
    {
        if (!filled($station) || !Schema::hasTable($table)) {
            return;
        }

        $columns = collect(['origin_location', 'destination_location', 'current_location', 'home_base', 'location', 'consignee_address'])
            ->filter(fn ($column) => $this->hasColumn($table, $column))
            ->values();

        if ($columns->isEmpty()) {
            return;
        }

        $query->where(function ($query) use ($columns, $table, $station) {
            foreach ($columns as $column) {
                $query->orWhere($table.'.'.$column, 'like', '%'.$station.'%');
            }
        });
    }

    private function stationFilteredExpenseSum(string $tenantId, Carbon $startDate, Carbon $endDate, string $station, ?string $category = null): float
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount')) {
            return 0;
        }

        $query = DB::table('expenses')
            ->where('expenses.tenant_id', $tenantId)
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expenses.expense_date', [$startDate, $endDate]))
            ->when($category && $this->hasColumn('expenses', 'category'), fn ($query) => $query->where('expenses.category', $category));

        if ($this->hasColumn('expenses', 'vehicle_id') && $this->hasTenantTable('vehicles')) {
            $query->leftJoin('vehicles', 'expenses.vehicle_id', '=', 'vehicles.id');
        }

        if ($this->hasColumn('expenses', 'trip_id') && $this->hasTenantTable('trips')) {
            $query->leftJoin('trips', 'expenses.trip_id', '=', 'trips.id');
        }

        $query->where(function ($query) use ($station) {
            if ($this->hasTenantTable('vehicles')) {
                foreach (['current_location', 'home_base'] as $column) {
                    if ($this->hasColumn('vehicles', $column)) {
                        $query->orWhere('vehicles.'.$column, 'like', '%'.$station.'%');
                    }
                }
            }

            if ($this->hasTenantTable('trips')) {
                foreach (['origin_location', 'destination_location'] as $column) {
                    if ($this->hasColumn('trips', $column)) {
                        $query->orWhere('trips.'.$column, 'like', '%'.$station.'%');
                    }
                }
            }
        });

        return (float) $query->sum('expenses.amount');
    }

    private function vehicleTripRows(string $tenantId, string $vehicleId, Carbon $startDate, Carbon $endDate, ?string $statusFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('trips') || !$this->hasColumn('trips', 'vehicle_id')) {
            return collect();
        }

        return DB::table('trips')
            ->where('tenant_id', $tenantId)
            ->where('vehicle_id', $vehicleId)
            ->when($statusFilter && $statusFilter !== 'all' && $this->hasColumn('trips', 'status'), fn ($query) => $query->where('status', $statusFilter))
            ->tap(fn ($query) => $this->applyStationFilter($query, 'trips', $stationFilter))
            ->when($this->hasColumn('trips', 'created_at'), fn ($query) => $query->whereBetween('created_at', [$startDate, $endDate]))
            ->get();
    }

    private function tripRevenue(string $tenantId, object $trip, Carbon $startDate, Carbon $endDate): float
    {
        $revenue = 0.0;
        $hasAllocatedRevenue = false;

        if ($this->hasTenantTable('trip_financials') && $this->hasColumn('trip_financials', 'allocated_revenue')) {
            $allocated = DB::table('trip_financials')
                ->where('trip_id', $trip->id)
                ->value('allocated_revenue');

            if ($allocated !== null) {
                $revenue += (float) $allocated;
                $hasAllocatedRevenue = true;
            }
        }

        if ($this->hasTenantTable('waybills') && $this->hasColumn('waybills', 'amount') && $this->hasColumn('waybills', 'trip_id')) {
            $revenue += (float) DB::table('waybills')
                ->where('tenant_id', $tenantId)
                ->where('trip_id', $trip->id)
                ->when($this->hasColumn('waybills', 'received_at'), fn ($query) => $query->whereBetween('received_at', [$startDate, $endDate]))
                ->sum('amount');
        }

        if (in_array($trip->trip_type ?? null, ['reposition', 'return_empty'], true)) {
            return $revenue;
        }

        if (!$hasAllocatedRevenue && !empty($trip->shipment_order_id) && $this->hasTenantTable('invoices') && $this->hasColumn('invoices', 'shipment_order_id')) {
            $invoiceRevenue = (float) DB::table('invoices')
                ->where('tenant_id', $tenantId)
                ->where('shipment_order_id', $trip->shipment_order_id)
                ->whereNotIn('status', ['cancelled', 'written_off'])
                ->when($this->hasColumn('invoices', 'issue_date'), fn ($query) => $query->whereBetween('issue_date', [$startDate, $endDate]))
                ->sum('total_amount');

            $tripCount = max(1, (int) DB::table('trips')
                ->where('tenant_id', $tenantId)
                ->where('shipment_order_id', $trip->shipment_order_id)
                ->when($this->hasColumn('trips', 'trip_type'), fn ($query) => $query->whereNotIn('trip_type', ['reposition', 'return_empty']))
                ->count());

            $revenue += $invoiceRevenue / $tripCount;
        }

        return $revenue;
    }

    private function vehicleExpenseTotal(string $tenantId, string $vehicleId, array $tripIds, Carbon $startDate, Carbon $endDate, bool $filterByTrips = false, array $categories = []): float
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount') || !$this->hasColumn('expenses', 'vehicle_id')) {
            return 0;
        }

        return (float) DB::table('expenses')
            ->where('tenant_id', $tenantId)
            ->where('vehicle_id', $vehicleId)
            ->when($filterByTrips && $this->hasColumn('expenses', 'trip_id'), fn ($query) => $query->whereIn('trip_id', $tripIds ?: ['__none__']))
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expense_date', [$startDate, $endDate]))
            ->when($categories && $this->hasColumn('expenses', 'category'), fn ($query) => $query->whereIn('category', $categories))
            ->sum('amount');
    }

    private function vehicleProfitRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $statusFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('vehicles')) {
            return collect();
        }

        return DB::table('vehicles')
            ->where('tenant_id', $tenantId)
            ->when($vehicleFilter, fn ($query) => $query->where('id', $vehicleFilter))
            ->when($this->hasColumn('vehicles', 'registration_number'), fn ($query) => $query->orderBy('registration_number'))
            ->limit(10)
            ->get()
            ->map(function ($vehicle) use ($tenantId, $startDate, $endDate, $statusFilter, $stationFilter) {
                $vehicleTrips = $this->vehicleTripRows($tenantId, $vehicle->id, $startDate, $endDate, $statusFilter, $stationFilter);
                $tripIds = $vehicleTrips->pluck('id')->filter()->values()->all();
                $expenses = $this->vehicleExpenseTotal($tenantId, $vehicle->id, $tripIds, $startDate, $endDate, (bool) $statusFilter);
                $trips = $vehicleTrips->count();
                $distance = $this->hasTenantTable('trips') && $this->hasColumn('trips', 'actual_distance_km') && $this->hasColumn('trips', 'vehicle_id')
                    ? (float) $vehicleTrips->sum(fn ($trip) => (float) (($trip->actual_distance_km ?? 0) ?: ($trip->route_distance_km ?? 0)))
                    : 0;
                $fuelCost = $this->vehicleExpenseTotal($tenantId, $vehicle->id, $tripIds, $startDate, $endDate, (bool) $statusFilter, ['fuel']);
                $maintenanceCost = $this->vehicleExpenseTotal($tenantId, $vehicle->id, $tripIds, $startDate, $endDate, (bool) $statusFilter, ['maintenance', 'repair', 'workshop', 'spare_parts']);
                $tyreCost = $this->vehicleExpenseTotal($tenantId, $vehicle->id, $tripIds, $startDate, $endDate, (bool) $statusFilter, ['tyre', 'tire']);
                $revenue = $vehicleTrips->sum(fn ($trip) => $this->tripRevenue($tenantId, $trip, $startDate, $endDate));

                return [
                    'id' => $vehicle->id,
                    'name' => $vehicle->registration_number ?? $vehicle->name ?? 'Vehicle '.$vehicle->id,
                    'type' => $vehicle->type ?? 'Vehicle',
                    'trips' => $trips,
                    'revenue' => $revenue,
                    'expenses' => $expenses,
                    'fuel_cost' => $fuelCost,
                    'maintenance_cost' => $maintenanceCost,
                    'tyre_cost' => $tyreCost,
                    'other_expenses' => max(0, $expenses - $fuelCost - $maintenanceCost - $tyreCost),
                    'profit' => $revenue - $expenses,
                    'cost_per_km' => $distance > 0 ? $expenses / $distance : 0,
                    'revenue_per_km' => $distance > 0 ? $revenue / $distance : 0,
                    'profit_per_km' => $distance > 0 ? ($revenue - $expenses) / $distance : 0,
                ];
            })
            ->sortByDesc('profit')
            ->values();
    }

    private function tripProfitRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $statusFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('trips')) {
            return collect();
        }

        return DB::table('trips')
            ->where('tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('trips', 'vehicle_id'), fn ($query) => $query->where('vehicle_id', $vehicleFilter))
            ->when($statusFilter && $statusFilter !== 'all' && $this->hasColumn('trips', 'status'), fn ($query) => $query->where('status', $statusFilter))
            ->tap(fn ($query) => $this->applyStationFilter($query, 'trips', $stationFilter))
            ->when($this->hasColumn('trips', 'created_at'), fn ($query) => $query->whereBetween('created_at', [$startDate, $endDate]))
            ->when($this->hasColumn('trips', 'created_at'), fn ($query) => $query->orderByDesc('created_at'))
            ->limit(8)
            ->get()
            ->map(function ($trip) use ($tenantId, $startDate, $endDate) {
                $expenses = $this->hasColumn('expenses', 'trip_id')
                    ? $this->tableSum('expenses', 'amount', $tenantId, $startDate, $endDate, 'expense_date', fn ($query) => $query->where('trip_id', $trip->id))
                    : 0;
                $distance = (float) (($trip->actual_distance_km ?? 0) ?: ($trip->route_distance_km ?? 0));
                $revenue = $this->tripRevenue($tenantId, $trip, $startDate, $endDate);

                return [
                    'id' => $trip->id,
                    'number' => $trip->trip_number ?? 'TR-'.$trip->id,
                    'route' => trim(($trip->origin_location ?? 'Origin').' to '.($trip->destination_location ?? 'Destination')),
                    'status' => $trip->status ?? 'unknown',
                    'revenue' => $revenue,
                    'expenses' => $expenses,
                    'fuel_cost' => $this->expenseAmountByCategory($tenantId, $trip->id, 'trip_id', ['fuel'], $startDate, $endDate),
                    'driver_allowance' => $this->expenseAmountByCategory($tenantId, $trip->id, 'trip_id', ['allowance', 'food'], $startDate, $endDate),
                    'repair_cost' => $this->expenseAmountByCategory($tenantId, $trip->id, 'trip_id', ['repair', 'maintenance', 'workshop'], $startDate, $endDate),
                    'distance' => $distance,
                    'profit' => $revenue - $expenses,
                    'profit_per_km' => $distance > 0 ? ($revenue - $expenses) / $distance : 0,
                ];
            });
    }

    private function driverRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('drivers')) {
            return collect();
        }

        return DB::table('drivers')
            ->where('tenant_id', $tenantId)
            ->when($this->hasColumn('drivers', 'name'), fn ($query) => $query->orderBy('name'))
            ->limit(8)
            ->get()
            ->map(function ($driver) use ($tenantId, $startDate, $endDate) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name ?? 'Driver '.$driver->id,
                    'trips' => $this->hasColumn('trips', 'driver_id')
                        ? $this->tableCount('trips', $tenantId, fn ($query) => $query->where('driver_id', $driver->id))
                        : 0,
                    'expenses' => $this->hasColumn('expenses', 'driver_id')
                        ? $this->tableSum('expenses', 'amount', $tenantId, $startDate, $endDate, 'expense_date', fn ($query) => $query->where('driver_id', $driver->id))
                        : 0,
                    'fuel_cost' => $this->expenseAmountByCategory($tenantId, $driver->id, 'driver_id', ['fuel'], $startDate, $endDate),
                    'incidents' => $this->driverIncidentCount($tenantId, $driver->id, $startDate, $endDate),
                    'status' => $driver->availability_status ?? $driver->status ?? 'active',
                ];
            });
    }

    private function driverExpenseRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount') || !$this->hasColumn('expenses', 'driver_id')) {
            return collect();
        }

        $query = DB::table('expenses')
            ->where('expenses.tenant_id', $tenantId)
            ->whereNotNull('expenses.driver_id')
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expenses.expense_date', [$startDate, $endDate]));

        if ($this->hasTenantTable('drivers')) {
            $query->leftJoin('drivers', 'expenses.driver_id', '=', 'drivers.id');
        }

        if ($this->hasTenantTable('trips') && $this->hasColumn('expenses', 'trip_id')) {
            $query->leftJoin('trips', 'expenses.trip_id', '=', 'trips.id');
        }

        return $query
            ->select('expenses.id')
            ->selectRaw($this->hasTenantTable('drivers') && $this->hasColumn('drivers', 'name') ? "COALESCE(drivers.name, 'Driver') as driver" : "'Driver' as driver")
            ->selectRaw($this->hasColumn('expenses', 'category') ? 'expenses.category as category' : "'expense' as category")
            ->selectRaw($this->hasColumn('expenses', 'custom_category') ? "COALESCE(NULLIF(expenses.custom_category, ''), expenses.category) as category_label" : ($this->hasColumn('expenses', 'category') ? 'expenses.category as category_label' : "'Expense' as category_label"))
            ->selectRaw($this->hasColumn('expenses', 'expense_date') ? 'expenses.expense_date as expense_date' : 'expenses.created_at as expense_date')
            ->selectRaw($this->hasColumn('expenses', 'status') ? 'expenses.status as status' : "'recorded' as status")
            ->selectRaw($this->hasColumn('expenses', 'currency') ? 'expenses.currency as currency' : "'TZS' as currency")
            ->selectRaw($this->hasTenantTable('trips') && $this->hasColumn('trips', 'trip_number') ? "COALESCE(trips.trip_number, 'No trip') as trip_number" : "'No trip' as trip_number")
            ->selectRaw('expenses.amount')
            ->orderByDesc('expense_date')
            ->limit(50)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'driver' => $row->driver,
                'category' => $row->category_label ?: $row->category,
                'trip_number' => $row->trip_number,
                'status' => $row->status,
                'expense_date' => $row->expense_date,
                'currency' => $row->currency,
                'amount' => (float) $row->amount,
                'url' => $this->routeIfExists('owner.expenses.show', $row->id),
            ]);
    }

    private function incidentRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('trip_exception_reports')) {
            return collect();
        }

        $query = DB::table('trip_exception_reports')
            ->where('trip_exception_reports.tenant_id', $tenantId)
            ->when($this->hasColumn('trip_exception_reports', 'created_at'), fn ($query) => $query->whereBetween('trip_exception_reports.created_at', [$startDate, $endDate]));

        if ($this->hasTenantTable('trips') && $this->hasColumn('trip_exception_reports', 'trip_id')) {
            $query->leftJoin('trips', 'trip_exception_reports.trip_id', '=', 'trips.id');
        }

        if ($this->hasTenantTable('drivers') && $this->hasTenantTable('trips') && $this->hasColumn('trip_exception_reports', 'trip_id') && $this->hasColumn('trips', 'driver_id')) {
            $query->leftJoin('drivers', 'trips.driver_id', '=', 'drivers.id');
        }

        return $query
            ->select('trip_exception_reports.id')
            ->selectRaw($this->hasColumn('trip_exception_reports', 'type') ? 'trip_exception_reports.type as incident_type' : "'incident' as incident_type")
            ->selectRaw($this->hasColumn('trip_exception_reports', 'status') ? 'trip_exception_reports.status as status' : "'open' as status")
            ->selectRaw($this->hasColumn('trip_exception_reports', 'description') ? 'trip_exception_reports.description as message' : "'' as message")
            ->selectRaw($this->hasColumn('trip_exception_reports', 'created_at') ? 'trip_exception_reports.created_at as reported_at' : 'NULL as reported_at')
            ->selectRaw($this->hasTenantTable('trips') && $this->hasColumn('trips', 'trip_number') && $this->hasColumn('trip_exception_reports', 'trip_id') ? "COALESCE(trips.trip_number, 'No trip') as trip_number" : "'No trip' as trip_number")
            ->selectRaw($this->hasTenantTable('drivers') && $this->hasColumn('drivers', 'name') && $this->hasTenantTable('trips') && $this->hasColumn('trip_exception_reports', 'trip_id') && $this->hasColumn('trips', 'driver_id') ? "COALESCE(drivers.name, 'Driver') as driver" : "'Driver' as driver")
            ->orderByDesc('reported_at')
            ->limit(40)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'incident_type' => $row->incident_type,
                'status' => $row->status,
                'message' => $row->message,
                'trip_number' => $row->trip_number,
                'driver' => $row->driver,
                'reported_at' => $row->reported_at,
            ]);
    }

    private function driverIncidentCount(string $tenantId, string $driverId, Carbon $startDate, Carbon $endDate): int
    {
        if (!$this->hasTenantTable('trip_exception_reports') || !$this->hasTenantTable('trips') || !$this->hasColumn('trips', 'driver_id')) {
            return 0;
        }

        return (int) DB::table('trip_exception_reports')
            ->join('trips', 'trip_exception_reports.trip_id', '=', 'trips.id')
            ->where('trip_exception_reports.tenant_id', $tenantId)
            ->where('trips.driver_id', $driverId)
            ->when($this->hasColumn('trip_exception_reports', 'created_at'), fn ($query) => $query->whereBetween('trip_exception_reports.created_at', [$startDate, $endDate]))
            ->count();
    }

    private function fuelRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount')) {
            return collect();
        }

        $query = DB::table('expenses')
            ->where('expenses.tenant_id', $tenantId)
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expense_date', [$startDate, $endDate]));

        if ($this->hasColumn('expenses', 'category')) {
            $query->where('category', 'fuel');
        }

        if ($this->hasColumn('expenses', 'vehicle_id') && $this->hasTenantTable('vehicles')) {
            $query->leftJoin('vehicles', 'expenses.vehicle_id', '=', 'vehicles.id')
                ->tap(fn ($query) => $this->applyStationFilter($query, 'vehicles', $stationFilter))
                ->selectRaw("vehicles.id as vehicle_id, COALESCE(vehicles.registration_number, 'Unassigned') as label, SUM(expenses.amount) as total")
                ->groupBy('vehicles.id', 'label');
        } else {
            $query->selectRaw("NULL as vehicle_id, 'Fuel' as label, SUM(amount) as total");
        }

        return $query->orderByDesc('total')->limit(8)->get();
    }

    private function maintenanceRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('vehicles')) {
            return collect();
        }

        return DB::table('vehicles')
            ->where('tenant_id', $tenantId)
            ->limit(8)
            ->get()
            ->map(function ($vehicle) use ($tenantId, $startDate, $endDate) {
                $cost = $this->expenseAmountByCategory($tenantId, $vehicle->id, 'vehicle_id', ['maintenance', 'repair', 'workshop', 'spare_parts'], $startDate, $endDate);

                return [
                    'id' => $vehicle->id,
                    'vehicle' => $vehicle->registration_number ?? 'Vehicle '.$vehicle->id,
                    'status' => $vehicle->status ?? 'unknown',
                    'next_service' => $vehicle->next_maintenance_at ?? null,
                    'cost' => $cost,
                    'overdue' => isset($vehicle->next_maintenance_at) && Carbon::parse($vehicle->next_maintenance_at)->isPast(),
                ];
            })
            ->sortByDesc('cost')
            ->values();
    }

    private function maintenanceBreakdownRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('maintenance_logs')) {
            return collect();
        }

        $query = DB::table('maintenance_logs')
            ->where('maintenance_logs.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('maintenance_logs', 'vehicle_id'), fn ($query) => $query->where('maintenance_logs.vehicle_id', $vehicleFilter))
            ->when($this->hasColumn('maintenance_logs', 'scheduled_at'), fn ($query) => $query->whereBetween('maintenance_logs.scheduled_at', [$startDate, $endDate]));

        if ($this->hasTenantTable('vehicles') && $this->hasColumn('maintenance_logs', 'vehicle_id')) {
            $query->leftJoin('vehicles', 'maintenance_logs.vehicle_id', '=', 'vehicles.id');
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        }

        $select = ['maintenance_logs.id'];
        foreach (['service_type', 'status', 'scheduled_at', 'completed_at', 'labor_cost', 'parts_cost', 'total_cost'] as $column) {
            if ($this->hasColumn('maintenance_logs', $column)) {
                $select[] = "maintenance_logs.{$column}";
            }
        }

        $query->select($select);
        foreach (['service_type', 'status', 'scheduled_at', 'completed_at', 'labor_cost', 'parts_cost', 'total_cost'] as $column) {
            if (!$this->hasColumn('maintenance_logs', $column)) {
                $query->selectRaw("NULL as {$column}");
            }
        }

        return $query
            ->when($this->hasTenantTable('vehicles'), fn ($query) => $query->selectRaw("COALESCE(vehicles.registration_number, 'Vehicle') as vehicle"))
            ->when(!$this->hasTenantTable('vehicles'), fn ($query) => $query->selectRaw("'Vehicle' as vehicle"))
            ->when($this->hasColumn('maintenance_logs', 'scheduled_at'), fn ($query) => $query->orderByDesc('maintenance_logs.scheduled_at'))
            ->when(!$this->hasColumn('maintenance_logs', 'scheduled_at'), fn ($query) => $query->orderByDesc('maintenance_logs.id'))
            ->limit(30)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'vehicle' => $row->vehicle,
                'service_type' => $row->service_type ?? 'maintenance',
                'status' => $row->status ?? 'unknown',
                'scheduled_at' => $row->scheduled_at,
                'completed_at' => $row->completed_at,
                'labor_cost' => (float) ($row->labor_cost ?? 0),
                'parts_cost' => (float) ($row->parts_cost ?? 0),
                'total_cost' => (float) ($row->total_cost ?? 0),
                'url' => $this->routeIfExists('owner.maintenance.show', $row->id),
            ]);
    }

    private function purchaseOrderRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('workshop_purchase_orders')) {
            return collect();
        }

        $query = DB::table('workshop_purchase_orders')
            ->where('tenant_id', $tenantId)
            ->when($this->hasColumn('workshop_purchase_orders', 'created_at'), fn ($query) => $query->whereBetween('created_at', [$startDate, $endDate]));

        $select = ['id'];
        foreach (['po_number', 'supplier_name', 'status', 'subtotal', 'tax_amount', 'total_amount', 'created_at', 'received_at'] as $column) {
            if ($this->hasColumn('workshop_purchase_orders', $column)) {
                $select[] = $column;
            }
        }

        $query->select($select);
        foreach (['po_number', 'supplier_name', 'status', 'subtotal', 'tax_amount', 'total_amount', 'created_at', 'received_at'] as $column) {
            if (!$this->hasColumn('workshop_purchase_orders', $column)) {
                $query->selectRaw("NULL as {$column}");
            }
        }

        return $query
            ->when($this->hasColumn('workshop_purchase_orders', 'created_at'), fn ($query) => $query->orderByDesc('created_at'))
            ->when(!$this->hasColumn('workshop_purchase_orders', 'created_at'), fn ($query) => $query->orderByDesc('id'))
            ->limit(30)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'po_number' => $row->po_number ?: 'Pending approval',
                'supplier_name' => $row->supplier_name ?: 'Supplier not set',
                'status' => $row->status ?? 'unknown',
                'subtotal' => (float) ($row->subtotal ?? 0),
                'tax_amount' => (float) ($row->tax_amount ?? 0),
                'total_amount' => (float) ($row->total_amount ?? 0),
                'created_at' => $row->created_at,
                'received_at' => $row->received_at,
                'url' => $this->routeIfExists('owner.workshop.purchase-orders.print', $row->id),
            ]);
    }

    private function purchaseOrderItemRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('workshop_purchase_order_items') || !$this->hasTenantTable('workshop_purchase_orders')) {
            return collect();
        }

        return DB::table('workshop_purchase_order_items')
            ->join('workshop_purchase_orders', 'workshop_purchase_order_items.workshop_purchase_order_id', '=', 'workshop_purchase_orders.id')
            ->where('workshop_purchase_order_items.tenant_id', $tenantId)
            ->when($this->hasColumn('workshop_purchase_orders', 'created_at'), fn ($query) => $query->whereBetween('workshop_purchase_orders.created_at', [$startDate, $endDate]))
            ->select([
                'workshop_purchase_order_items.id',
                'workshop_purchase_orders.id as purchase_order_id',
                'workshop_purchase_order_items.item_name',
                'workshop_purchase_order_items.part_number',
                'workshop_purchase_order_items.quantity_ordered',
                'workshop_purchase_order_items.quantity_received',
                'workshop_purchase_order_items.unit_cost',
                'workshop_purchase_order_items.total_cost',
            ])
            ->selectRaw($this->hasColumn('workshop_purchase_orders', 'po_number') ? "COALESCE(workshop_purchase_orders.po_number, 'Pending approval') as po_number" : "'Purchase order' as po_number")
            ->selectRaw($this->hasColumn('workshop_purchase_orders', 'supplier_name') ? "COALESCE(workshop_purchase_orders.supplier_name, 'Supplier') as supplier_name" : "'Supplier' as supplier_name")
            ->selectRaw($this->hasColumn('workshop_purchase_orders', 'status') ? 'workshop_purchase_orders.status as status' : "'recorded' as status")
            ->selectRaw($this->hasColumn('workshop_purchase_orders', 'created_at') ? 'workshop_purchase_orders.created_at as created_at' : 'NULL as created_at')
            ->orderByDesc('created_at')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'purchase_order_id' => $row->purchase_order_id,
                'po_number' => $row->po_number,
                'supplier_name' => $row->supplier_name,
                'status' => $row->status,
                'item_name' => $row->item_name,
                'part_number' => $row->part_number,
                'quantity_ordered' => (float) $row->quantity_ordered,
                'quantity_received' => (float) $row->quantity_received,
                'unit_cost' => (float) $row->unit_cost,
                'total_cost' => (float) $row->total_cost,
                'created_at' => $row->created_at,
                'url' => $this->routeIfExists('owner.workshop.purchase-orders.print', $row->purchase_order_id),
            ]);
    }

    private function partInventoryRows(string $tenantId)
    {
        if (!$this->hasTenantTable('spare_parts')) {
            return collect();
        }

        return DB::table('spare_parts')
            ->where('tenant_id', $tenantId)
            ->select('id')
            ->selectRaw($this->hasColumn('spare_parts', 'part_number') ? 'part_number' : "'' as part_number")
            ->selectRaw($this->hasColumn('spare_parts', 'name') ? 'name' : "'Part' as name")
            ->selectRaw($this->hasColumn('spare_parts', 'category') ? 'category' : "'other' as category")
            ->selectRaw($this->hasColumn('spare_parts', 'current_stock') ? 'current_stock' : '0 as current_stock')
            ->selectRaw($this->hasColumn('spare_parts', 'reserved_stock') ? 'reserved_stock' : '0 as reserved_stock')
            ->selectRaw($this->hasColumn('spare_parts', 'reorder_level') ? 'reorder_level' : '0 as reorder_level')
            ->selectRaw($this->hasColumn('spare_parts', 'unit_cost') ? 'unit_cost' : '0 as unit_cost')
            ->selectRaw($this->hasColumn('spare_parts', 'supplier_name') ? "COALESCE(supplier_name, 'Supplier not set') as supplier_name" : "'Supplier not set' as supplier_name")
            ->selectRaw($this->hasColumn('spare_parts', 'last_purchase_date') ? 'last_purchase_date' : 'NULL as last_purchase_date')
            ->when($this->hasColumn('spare_parts', 'is_active'), fn ($query) => $query->where('is_active', true))
            ->orderByRaw($this->hasColumn('spare_parts', 'current_stock') && $this->hasColumn('spare_parts', 'reorder_level') ? '(current_stock <= reorder_level) DESC' : 'id DESC')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'part_number' => $row->part_number,
                'name' => $row->name,
                'category' => $row->category,
                'current_stock' => (float) $row->current_stock,
                'reserved_stock' => (float) $row->reserved_stock,
                'available_stock' => max(0, (float) $row->current_stock - (float) $row->reserved_stock),
                'reorder_level' => (float) $row->reorder_level,
                'unit_cost' => (float) $row->unit_cost,
                'stock_value' => (float) $row->current_stock * (float) $row->unit_cost,
                'supplier_name' => $row->supplier_name,
                'last_purchase_date' => $row->last_purchase_date,
                'needs_reorder' => (float) $row->current_stock <= (float) $row->reorder_level,
            ]);
    }

    private function partMovementRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('spare_part_movements')) {
            return collect();
        }

        $query = DB::table('spare_part_movements')
            ->where('spare_part_movements.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('spare_part_movements', 'vehicle_id'), fn ($query) => $query->where('spare_part_movements.vehicle_id', $vehicleFilter))
            ->when($this->hasColumn('spare_part_movements', 'created_at'), fn ($query) => $query->whereBetween('spare_part_movements.created_at', [$startDate, $endDate]));

        if ($this->hasTenantTable('spare_parts') && $this->hasColumn('spare_part_movements', 'spare_part_id')) {
            $query->leftJoin('spare_parts', 'spare_part_movements.spare_part_id', '=', 'spare_parts.id');
        }

        if ($this->hasTenantTable('vehicles') && $this->hasColumn('spare_part_movements', 'vehicle_id')) {
            $query->leftJoin('vehicles', 'spare_part_movements.vehicle_id', '=', 'vehicles.id');
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        }

        if ($this->hasTenantTable('maintenance_logs') && $this->hasColumn('spare_part_movements', 'maintenance_log_id')) {
            $query->leftJoin('maintenance_logs', 'spare_part_movements.maintenance_log_id', '=', 'maintenance_logs.id');
        }

        return $query
            ->select('spare_part_movements.id')
            ->selectRaw($this->hasColumn('spare_part_movements', 'movement_type') ? 'spare_part_movements.movement_type' : "'movement' as movement_type")
            ->selectRaw($this->hasColumn('spare_part_movements', 'quantity') ? 'spare_part_movements.quantity' : '0 as quantity')
            ->selectRaw($this->hasColumn('spare_part_movements', 'unit_cost') ? 'spare_part_movements.unit_cost' : '0 as unit_cost')
            ->selectRaw($this->hasColumn('spare_part_movements', 'total_cost') ? 'spare_part_movements.total_cost' : '0 as total_cost')
            ->selectRaw($this->hasColumn('spare_part_movements', 'reference_number') ? 'spare_part_movements.reference_number' : 'NULL as reference_number')
            ->selectRaw($this->hasColumn('spare_part_movements', 'created_at') ? 'spare_part_movements.created_at' : 'NULL as created_at')
            ->selectRaw($this->hasTenantTable('spare_parts') ? "COALESCE(spare_parts.name, 'Part removed') as part_name" : "'Part' as part_name")
            ->selectRaw($this->hasTenantTable('spare_parts') && $this->hasColumn('spare_parts', 'part_number') ? 'spare_parts.part_number as part_number' : "'' as part_number")
            ->selectRaw($this->hasTenantTable('vehicles') && $this->hasColumn('vehicles', 'registration_number') ? "COALESCE(vehicles.registration_number, 'No vehicle') as vehicle" : "'No vehicle' as vehicle")
            ->selectRaw($this->hasTenantTable('maintenance_logs') && $this->hasColumn('maintenance_logs', 'job_card_number') ? 'maintenance_logs.job_card_number as job_card_number' : 'NULL as job_card_number')
            ->selectRaw($this->hasColumn('spare_part_movements', 'maintenance_log_id') ? 'spare_part_movements.maintenance_log_id' : 'NULL as maintenance_log_id')
            ->orderByDesc('created_at')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'movement_type' => $row->movement_type,
                'part_name' => $row->part_name,
                'part_number' => $row->part_number,
                'vehicle' => $row->vehicle,
                'job_card_number' => $row->job_card_number,
                'maintenance_log_id' => $row->maintenance_log_id,
                'quantity' => (float) $row->quantity,
                'unit_cost' => (float) $row->unit_cost,
                'total_cost' => (float) $row->total_cost,
                'reference_number' => $row->reference_number,
                'created_at' => $row->created_at,
                'url' => $this->routeIfExists('owner.maintenance.show', $row->maintenance_log_id),
            ]);
    }

    private function installedPartRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('vehicle_parts')) {
            return collect();
        }

        $query = DB::table('vehicle_parts')
            ->where('vehicle_parts.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('vehicle_parts', 'vehicle_id'), fn ($query) => $query->where('vehicle_parts.vehicle_id', $vehicleFilter))
            ->when($this->hasColumn('vehicle_parts', 'installation_date'), fn ($query) => $query->whereBetween('vehicle_parts.installation_date', [$startDate->toDateString(), $endDate->toDateString()]));

        if ($this->hasTenantTable('spare_parts') && $this->hasColumn('vehicle_parts', 'spare_part_id')) {
            $query->leftJoin('spare_parts', 'vehicle_parts.spare_part_id', '=', 'spare_parts.id');
        }

        if ($this->hasTenantTable('vehicles') && $this->hasColumn('vehicle_parts', 'vehicle_id')) {
            $query->leftJoin('vehicles', 'vehicle_parts.vehicle_id', '=', 'vehicles.id');
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        }

        if ($this->hasTenantTable('maintenance_logs') && $this->hasColumn('vehicle_parts', 'maintenance_log_id')) {
            $query->leftJoin('maintenance_logs', 'vehicle_parts.maintenance_log_id', '=', 'maintenance_logs.id');
        }

        return $query
            ->select('vehicle_parts.id')
            ->selectRaw($this->hasColumn('vehicle_parts', 'quantity') ? 'vehicle_parts.quantity' : '1 as quantity')
            ->selectRaw($this->hasColumn('vehicle_parts', 'installation_date') ? 'vehicle_parts.installation_date' : 'NULL as installation_date')
            ->selectRaw($this->hasColumn('vehicle_parts', 'installation_odometer') ? 'vehicle_parts.installation_odometer' : 'NULL as installation_odometer')
            ->selectRaw($this->hasColumn('vehicle_parts', 'status') ? 'vehicle_parts.status' : "'active' as status")
            ->selectRaw($this->hasColumn('vehicle_parts', 'cost_allocated') ? 'vehicle_parts.cost_allocated' : '0 as cost_allocated')
            ->selectRaw($this->hasColumn('vehicle_parts', 'maintenance_log_id') ? 'vehicle_parts.maintenance_log_id' : 'NULL as maintenance_log_id')
            ->selectRaw($this->hasTenantTable('spare_parts') ? "COALESCE(spare_parts.name, 'Part removed') as part_name" : "'Part' as part_name")
            ->selectRaw($this->hasTenantTable('spare_parts') && $this->hasColumn('spare_parts', 'part_number') ? 'spare_parts.part_number as part_number' : "'' as part_number")
            ->selectRaw($this->hasTenantTable('vehicles') && $this->hasColumn('vehicles', 'registration_number') ? "COALESCE(vehicles.registration_number, 'Vehicle') as vehicle" : "'Vehicle' as vehicle")
            ->selectRaw($this->hasTenantTable('maintenance_logs') && $this->hasColumn('maintenance_logs', 'job_card_number') ? 'maintenance_logs.job_card_number as job_card_number' : 'NULL as job_card_number')
            ->orderByDesc('installation_date')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'part_name' => $row->part_name,
                'part_number' => $row->part_number,
                'vehicle' => $row->vehicle,
                'job_card_number' => $row->job_card_number,
                'maintenance_log_id' => $row->maintenance_log_id,
                'quantity' => (float) $row->quantity,
                'installation_date' => $row->installation_date,
                'installation_odometer' => $row->installation_odometer,
                'status' => $row->status,
                'cost_allocated' => (float) $row->cost_allocated,
                'url' => $this->routeIfExists('owner.maintenance.show', $row->maintenance_log_id),
            ]);
    }

    private function workshopRequestRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('workshop_requests')) {
            return collect();
        }

        $query = DB::table('workshop_requests')
            ->where('workshop_requests.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('workshop_requests', 'vehicle_id'), fn ($query) => $query->where('workshop_requests.vehicle_id', $vehicleFilter))
            ->when($this->hasColumn('workshop_requests', 'created_at'), fn ($query) => $query->whereBetween('workshop_requests.created_at', [$startDate, $endDate]));

        if ($this->hasTenantTable('vehicles') && $this->hasColumn('workshop_requests', 'vehicle_id')) {
            $query->leftJoin('vehicles', 'workshop_requests.vehicle_id', '=', 'vehicles.id');
            $this->applyStationFilter($query, 'vehicles', $stationFilter);
        }

        return $query
            ->select('workshop_requests.id')
            ->selectRaw($this->hasColumn('workshop_requests', 'request_number') ? 'workshop_requests.request_number' : 'workshop_requests.id as request_number')
            ->selectRaw($this->hasColumn('workshop_requests', 'source_type') ? 'workshop_requests.source_type' : "'manual' as source_type")
            ->selectRaw($this->hasColumn('workshop_requests', 'urgency') ? 'workshop_requests.urgency' : "'medium' as urgency")
            ->selectRaw($this->hasColumn('workshop_requests', 'status') ? 'workshop_requests.status' : "'pending' as status")
            ->selectRaw($this->hasColumn('workshop_requests', 'description') ? 'workshop_requests.description' : "'' as description")
            ->selectRaw($this->hasColumn('workshop_requests', 'total_parts_cost') ? 'workshop_requests.total_parts_cost' : '0 as total_parts_cost')
            ->selectRaw($this->hasColumn('workshop_requests', 'total_labor_cost') ? 'workshop_requests.total_labor_cost' : '0 as total_labor_cost')
            ->selectRaw($this->hasColumn('workshop_requests', 'total_cost') ? 'workshop_requests.total_cost' : '0 as total_cost')
            ->selectRaw($this->hasColumn('workshop_requests', 'created_at') ? 'workshop_requests.created_at' : 'NULL as created_at')
            ->selectRaw($this->hasColumn('workshop_requests', 'installed_at') ? 'workshop_requests.installed_at' : 'NULL as installed_at')
            ->selectRaw($this->hasTenantTable('vehicles') && $this->hasColumn('vehicles', 'registration_number') ? "COALESCE(vehicles.registration_number, 'Vehicle') as vehicle" : "'Vehicle' as vehicle")
            ->orderByDesc('created_at')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'request_number' => $row->request_number,
                'vehicle' => $row->vehicle,
                'source_type' => $row->source_type,
                'urgency' => $row->urgency,
                'status' => $row->status,
                'description' => $row->description,
                'total_parts_cost' => (float) $row->total_parts_cost,
                'total_labor_cost' => (float) $row->total_labor_cost,
                'total_cost' => (float) $row->total_cost,
                'created_at' => $row->created_at,
                'installed_at' => $row->installed_at,
            ]);
    }

    private function expenseBreakdownRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('expenses')) {
            return collect();
        }

        $query = DB::table('expenses')
            ->where('expenses.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('expenses', 'vehicle_id'), fn ($query) => $query->where('expenses.vehicle_id', $vehicleFilter))
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expenses.expense_date', [$startDate, $endDate]));

        if ($this->hasTenantTable('vehicles') && $this->hasColumn('expenses', 'vehicle_id')) {
            $query->leftJoin('vehicles', 'expenses.vehicle_id', '=', 'vehicles.id');
        }

        if ($this->hasTenantTable('trips') && $this->hasColumn('expenses', 'trip_id')) {
            $query->leftJoin('trips', 'expenses.trip_id', '=', 'trips.id');
        }

        if ($stationFilter) {
            $query->where(function ($query) use ($stationFilter) {
                if ($this->hasTenantTable('vehicles')) {
                    foreach (['current_location', 'home_base'] as $column) {
                        if ($this->hasColumn('vehicles', $column)) {
                            $query->orWhere('vehicles.'.$column, 'like', '%'.$stationFilter.'%');
                        }
                    }
                }

                if ($this->hasTenantTable('trips')) {
                    foreach (['origin_location', 'destination_location'] as $column) {
                        if ($this->hasColumn('trips', $column)) {
                            $query->orWhere('trips.'.$column, 'like', '%'.$stationFilter.'%');
                        }
                    }
                }
            });
        }

        $select = ['expenses.id'];
        foreach (['category', 'custom_category', 'amount', 'currency', 'status', 'expense_date', 'description'] as $column) {
            if ($this->hasColumn('expenses', $column)) {
                $select[] = "expenses.{$column}";
            }
        }

        $query->select($select);
        foreach (['category', 'custom_category', 'amount', 'currency', 'status', 'expense_date', 'description'] as $column) {
            if (!$this->hasColumn('expenses', $column)) {
                $query->selectRaw("NULL as {$column}");
            }
        }

        return $query
            ->when($this->hasTenantTable('vehicles'), fn ($query) => $query->selectRaw("COALESCE(vehicles.registration_number, 'No vehicle') as vehicle"))
            ->when(!$this->hasTenantTable('vehicles'), fn ($query) => $query->selectRaw("'No vehicle' as vehicle"))
            ->when($this->hasTenantTable('trips') && $this->hasColumn('trips', 'trip_number'), fn ($query) => $query->selectRaw("COALESCE(trips.trip_number, 'No trip') as trip_number"))
            ->when(!$this->hasTenantTable('trips') || !$this->hasColumn('trips', 'trip_number'), fn ($query) => $query->selectRaw("'No trip' as trip_number"))
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->orderByDesc('expenses.expense_date'))
            ->when(!$this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->orderByDesc('expenses.id'))
            ->limit(40)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'category' => $row->custom_category ?: $row->category,
                'vehicle' => $row->vehicle,
                'trip_number' => $row->trip_number,
                'amount' => (float) $row->amount,
                'currency' => $row->currency,
                'status' => $row->status,
                'expense_date' => $row->expense_date,
                'description' => $row->description,
                'url' => $this->routeIfExists('owner.expenses.show', $row->id),
            ]);
    }

    private function cargoRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $stationFilter = null)
    {
        $rows = collect();

        foreach (['waybills' => 'Waybills', 'consignments' => 'Consignments', 'shipment_orders' => 'Enterprise bookings', 'parcel_manifests' => 'Manifests'] as $table => $label) {
            if (!$this->hasTenantTable($table)) {
                continue;
            }

            $dateColumn = $this->hasColumn($table, 'received_at') ? 'received_at' : 'created_at';

            $rows->push([
                'label' => $label,
                'created' => $this->tableCount($table, $tenantId, function ($query) use ($table, $startDate, $endDate, $stationFilter) {
                    $this->applyDateRange($query, $table, $startDate, $endDate);
                    $this->applyStationFilter($query, $table, $stationFilter);
                }),
                'delivered' => $this->countByStatuses($table, $tenantId, ['delivered', 'completed', 'picked_up'], $startDate, $endDate, $dateColumn, $stationFilter),
                'pending' => $this->countByStatuses($table, $tenantId, ['pending', 'received', 'ready_for_pickup', 'in_transit'], $startDate, $endDate, $dateColumn, $stationFilter),
            ]);
        }

        return $rows;
    }

    private function cargoBreakdownRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('consignments')) {
            return collect();
        }

        $query = DB::table('consignments')
            ->where('consignments.tenant_id', $tenantId)
            ->when($this->hasColumn('consignments', 'created_at'), fn ($query) => $query->whereBetween('consignments.created_at', [$startDate, $endDate]));

        if ($this->hasTenantTable('trips') && $this->hasColumn('consignments', 'trip_id')) {
            $query->leftJoin('trips', 'consignments.trip_id', '=', 'trips.id');
        }

        if ($this->hasTenantTable('trip_stops') && $this->hasColumn('consignments', 'dropoff_stop_id')) {
            $query->leftJoin('trip_stops', 'consignments.dropoff_stop_id', '=', 'trip_stops.id');
        }

        if ($stationFilter) {
            $query->where(function ($query) use ($stationFilter) {
                if ($this->hasTenantTable('trip_stops') && $this->hasColumn('trip_stops', 'location')) {
                    $query->orWhere('trip_stops.location', 'like', '%'.$stationFilter.'%');
                }

                if ($this->hasTenantTable('trips')) {
                    foreach (['origin_location', 'destination_location'] as $column) {
                        if ($this->hasColumn('trips', $column)) {
                            $query->orWhere('trips.'.$column, 'like', '%'.$stationFilter.'%');
                        }
                    }
                }

                foreach (['consignee_address', 'origin_location', 'destination_location'] as $column) {
                    if ($this->hasColumn('consignments', $column)) {
                        $query->orWhere('consignments.'.$column, 'like', '%'.$stationFilter.'%');
                    }
                }
            });
        }

        return $query
            ->select('consignments.id')
            ->selectRaw($this->hasColumn('consignments', 'trip_id') ? 'consignments.trip_id as trip_id' : 'NULL as trip_id')
            ->selectRaw($this->hasColumn('consignments', 'waybill_id') ? 'consignments.waybill_id as waybill_id' : 'NULL as waybill_id')
            ->selectRaw($this->hasColumn('consignments', 'consignment_number') ? 'consignments.consignment_number as consignment_number' : 'consignments.id as consignment_number')
            ->selectRaw($this->hasColumn('consignments', 'cargo_owner_type') ? 'consignments.cargo_owner_type as cargo_owner_type' : "'cargo' as cargo_owner_type")
            ->selectRaw($this->hasColumn('consignments', 'status') ? 'consignments.status as status' : "'pending' as status")
            ->selectRaw($this->hasColumn('consignments', 'description') ? 'consignments.description as description' : "'' as description")
            ->selectRaw($this->hasColumn('consignments', 'weight_kg') ? 'consignments.weight_kg as weight_kg' : '0 as weight_kg')
            ->selectRaw($this->hasColumn('consignments', 'quantity_units') ? 'consignments.quantity_units as quantity_units' : '1 as quantity_units')
            ->selectRaw($this->hasColumn('consignments', 'freight_charge') ? 'consignments.freight_charge as freight_charge' : '0 as freight_charge')
            ->selectRaw($this->hasColumn('consignments', 'currency') ? 'consignments.currency as currency' : "'TZS' as currency")
            ->selectRaw($this->hasColumn('consignments', 'created_at') ? 'consignments.created_at as created_at' : 'NULL as created_at')
            ->selectRaw($this->hasColumn('consignments', 'individual_name') ? "COALESCE(consignments.individual_name, consignments.consignee_name, 'Customer') as customer_name" : "'Customer' as customer_name")
            ->selectRaw($this->hasTenantTable('trips') && $this->hasColumn('trips', 'trip_number') ? "COALESCE(trips.trip_number, 'Not assigned') as trip_number" : "'Not assigned' as trip_number")
            ->selectRaw($this->hasTenantTable('trip_stops') ? "COALESCE(trip_stops.location, consignments.consignee_address, 'Destination') as destination" : ($this->hasColumn('consignments', 'consignee_address') ? "COALESCE(consignments.consignee_address, 'Destination') as destination" : "'Destination' as destination"))
            ->orderByDesc('created_at')
            ->limit(80)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'trip_id' => $row->trip_id,
                'waybill_id' => $row->waybill_id,
                'consignment_number' => $row->consignment_number,
                'cargo_owner_type' => $row->cargo_owner_type,
                'customer_name' => $row->customer_name,
                'destination' => $row->destination,
                'trip_number' => $row->trip_number,
                'status' => $row->status,
                'description' => $row->description,
                'weight_kg' => (float) $row->weight_kg,
                'quantity_units' => (float) $row->quantity_units,
                'freight_charge' => (float) $row->freight_charge,
                'currency' => $row->currency,
                'created_at' => $row->created_at,
                'url' => $row->waybill_id
                    ? $this->routeIfExists('front-desk.waybills.show', $row->waybill_id)
                    : $this->routeIfExists('dispatcher.trips.show', $row->trip_id),
            ]);
    }

    private function utilizationRows(string $tenantId)
    {
        if (!$this->hasTenantTable('vehicles')) {
            return collect();
        }

        $locationColumn = $this->hasColumn('vehicles', 'current_location') ? 'current_location' : null;
        $statusColumn = $this->hasColumn('vehicles', 'status') ? 'status' : null;

        return DB::table('vehicles')
            ->where('tenant_id', $tenantId)
            ->selectRaw(($locationColumn ? "COALESCE({$locationColumn}, 'Unknown')" : "'Unknown'").' as location')
            ->selectRaw('COUNT(*) as total')
            ->when($statusColumn, fn ($query) => $query->selectRaw("SUM(CASE WHEN {$statusColumn} = 'available' THEN 1 ELSE 0 END) as available"))
            ->when(!$statusColumn, fn ($query) => $query->selectRaw('0 as available'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->limit(8)
            ->get();
    }

    private function complianceRows(string $tenantId)
    {
        $rows = collect();
        $today = now()->startOfDay();
        $soon = now()->addDays(30)->endOfDay();

        if (Schema::hasTable('vehicle_documents') && Schema::hasTable('vehicles')) {
            $rows = $rows->merge(
                DB::table('vehicle_documents')
                    ->join('vehicles', 'vehicle_documents.vehicle_id', '=', 'vehicles.id')
                    ->where('vehicles.tenant_id', $tenantId)
                    ->select([
                        'vehicle_documents.id',
                        'vehicle_documents.vehicle_id as owner_id',
                        'vehicles.registration_number as owner_name',
                        'vehicle_documents.type',
                        'vehicle_documents.expiry_date',
                        'vehicle_documents.file_url',
                    ])
                    ->selectRaw("'vehicle' as owner_type")
                    ->get()
            );
        }

        if (Schema::hasTable('driver_documents') && Schema::hasTable('drivers')) {
            $rows = $rows->merge(
                DB::table('driver_documents')
                    ->join('drivers', 'driver_documents.driver_id', '=', 'drivers.id')
                    ->where('drivers.tenant_id', $tenantId)
                    ->select([
                        'driver_documents.id',
                        'driver_documents.driver_id as owner_id',
                        'drivers.name as owner_name',
                        'driver_documents.type',
                        'driver_documents.expiry_date',
                        'driver_documents.file_url',
                    ])
                    ->selectRaw("'driver' as owner_type")
                    ->get()
            );
        }

        return $rows
            ->map(function ($row) use ($today, $soon) {
                $expiry = $row->expiry_date ? Carbon::parse($row->expiry_date) : null;
                $status = 'no_expiry';

                if ($expiry && $expiry->lt($today)) {
                    $status = 'expired';
                } elseif ($expiry && $expiry->lte($soon)) {
                    $status = 'expiring_soon';
                } elseif ($expiry) {
                    $status = 'active';
                }

                return [
                    'id' => $row->id,
                    'owner_type' => $row->owner_type,
                    'owner_id' => $row->owner_id,
                    'owner_name' => $row->owner_name,
                    'type' => $row->type,
                    'expiry_date' => $row->expiry_date,
                    'file_url' => $row->file_url,
                    'status' => $status,
                    'days_remaining' => $expiry ? $today->diffInDays($expiry, false) : null,
                ];
            })
            ->sortBy(fn ($row) => match ($row['status']) {
                'expired' => 0,
                'expiring_soon' => 1,
                'no_expiry' => 2,
                default => 3,
            })
            ->values();
    }

    private function revenueBreakdownRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $stationFilter = null)
    {
        $rows = collect();

        if ($this->hasTenantTable('invoices') && $this->hasColumn('invoices', 'total_amount')) {
            $query = DB::table('invoices')
                ->where('invoices.tenant_id', $tenantId)
                ->when($this->hasColumn('invoices', 'issue_date'), fn ($query) => $query->whereBetween('invoices.issue_date', [$startDate, $endDate]));

            if ($this->hasTenantTable('customers') && $this->hasColumn('invoices', 'customer_id')) {
                $query->leftJoin('customers', 'invoices.customer_id', '=', 'customers.id');
            }

            $query->select('invoices.id')
                ->selectRaw("'Invoice' as source")
                ->selectRaw($this->hasColumn('invoices', 'invoice_number') ? 'invoices.invoice_number as reference' : 'invoices.id as reference')
                ->selectRaw($this->hasColumn('invoices', 'issue_date') ? 'invoices.issue_date as report_date' : 'invoices.created_at as report_date')
                ->selectRaw($this->hasColumn('invoices', 'status') ? 'invoices.status as status' : "'recorded' as status")
                ->selectRaw($this->hasColumn('invoices', 'currency') ? 'invoices.currency as currency' : "'TZS' as currency")
                ->selectRaw('invoices.total_amount as amount')
                    ->selectRaw($this->hasTenantTable('customers') && $this->hasColumn('customers', 'name') ? "COALESCE(customers.name, 'Customer') as customer" : "'Customer' as customer");

            $rows = $rows->merge($query->limit(40)->get());
        }

        if ($this->hasTenantTable('waybills') && $this->hasColumn('waybills', 'amount')) {
            $query = DB::table('waybills')
                ->where('waybills.tenant_id', $tenantId)
                ->when($this->hasColumn('waybills', 'received_at'), fn ($query) => $query->whereBetween('waybills.received_at', [$startDate, $endDate]));

            $this->applyStationFilter($query, 'waybills', $stationFilter);

            $query->select('waybills.id')
                ->selectRaw("'Waybill' as source")
                ->selectRaw($this->hasColumn('waybills', 'tracking_number') ? 'waybills.tracking_number as reference' : 'waybills.id as reference')
                ->selectRaw($this->hasColumn('waybills', 'received_at') ? 'waybills.received_at as report_date' : 'waybills.created_at as report_date')
                ->selectRaw($this->hasColumn('waybills', 'status') ? 'waybills.status as status' : "'recorded' as status")
                ->selectRaw($this->hasColumn('waybills', 'currency') ? 'waybills.currency as currency' : "'TZS' as currency")
                ->selectRaw('waybills.amount')
                ->selectRaw($this->hasColumn('waybills', 'shipper_name') ? 'waybills.shipper_name as customer' : "'Walk-in customer' as customer");

            $rows = $rows->merge($query->limit(40)->get());
        }

        return $rows
            ->sortByDesc('report_date')
            ->take(60)
            ->values()
            ->map(fn ($row) => [
                'id' => $row->id,
                'source' => $row->source,
                'reference' => $row->reference,
                'customer' => $row->customer,
                'status' => $row->status,
                'report_date' => $row->report_date,
                'currency' => $row->currency,
                'amount' => (float) $row->amount,
                'url' => $row->source === 'Invoice'
                    ? $this->routeIfExists('finance.invoices.show', $row->id)
                    : $this->routeIfExists('front-desk.waybills.show', $row->id),
            ]);
    }

    private function tripStopRows(string $tenantId, Carbon $startDate, Carbon $endDate, ?string $vehicleFilter = null, ?string $statusFilter = null, ?string $stationFilter = null)
    {
        if (!$this->hasTenantTable('trip_stops') || !$this->hasTenantTable('trips')) {
            return collect();
        }

        $query = DB::table('trip_stops')
            ->join('trips', 'trip_stops.trip_id', '=', 'trips.id')
            ->where('trip_stops.tenant_id', $tenantId)
            ->when($vehicleFilter && $this->hasColumn('trips', 'vehicle_id'), fn ($query) => $query->where('trips.vehicle_id', $vehicleFilter))
            ->when($statusFilter && $statusFilter !== 'all' && $this->hasColumn('trips', 'status'), fn ($query) => $query->where('trips.status', $statusFilter))
            ->when($this->hasColumn('trip_stops', 'planned_arrival_at'), fn ($query) => $query->whereBetween('trip_stops.planned_arrival_at', [$startDate, $endDate]));

        if ($stationFilter) {
            $query->where(function ($query) use ($stationFilter) {
                if ($this->hasColumn('trip_stops', 'location')) {
                    $query->orWhere('trip_stops.location', 'like', '%'.$stationFilter.'%');
                }

                foreach (['origin_location', 'destination_location'] as $column) {
                    if ($this->hasColumn('trips', $column)) {
                        $query->orWhere('trips.'.$column, 'like', '%'.$stationFilter.'%');
                    }
                }
            });
        }

        return $query
            ->select([
                'trip_stops.id',
                'trip_stops.trip_id',
                'trip_stops.stop_order',
                'trip_stops.location',
                'trip_stops.stop_type',
                'trip_stops.status',
                'trip_stops.planned_arrival_at',
                'trip_stops.actual_arrival_at',
                'trip_stops.completed_at',
            ])
            ->selectRaw($this->hasColumn('trips', 'trip_number') ? 'trips.trip_number as trip_number' : 'trips.id as trip_number')
            ->orderByDesc('trip_stops.planned_arrival_at')
            ->orderBy('trip_stops.stop_order')
            ->limit(60)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'trip_id' => $row->trip_id,
                'trip_number' => $row->trip_number,
                'stop_order' => $row->stop_order,
                'location' => $row->location,
                'stop_type' => $row->stop_type,
                'status' => $row->status,
                'planned_arrival_at' => $row->planned_arrival_at,
                'actual_arrival_at' => $row->actual_arrival_at,
                'completed_at' => $row->completed_at,
            ]);
    }

    private function vehicleProfitChartRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        return $this->vehicleProfitRows($tenantId, $startDate, $endDate)
            ->take(8)
            ->map(fn ($row) => ['id' => $row['id'], 'label' => $row['name'], 'total' => $row['profit']])
            ->values();
    }

    private function statusRows(string $table, string $tenantId, Carbon $startDate, Carbon $endDate, string $dateColumn = 'created_at')
    {
        if (!$this->hasTenantTable($table) || !$this->hasColumn($table, 'status')) {
            return collect();
        }

        return DB::table($table)
            ->selectRaw('status as label, COUNT(*) as total')
            ->where('tenant_id', $tenantId)
            ->when($this->hasColumn($table, $dateColumn), fn ($query) => $query->whereBetween($dateColumn, [$startDate, $endDate]))
            ->groupBy('status')
            ->orderByDesc('total')
            ->limit(8)
            ->get();
    }

    private function countByStatuses(string $table, string $tenantId, array $statuses, Carbon $startDate, Carbon $endDate, string $dateColumn = 'created_at', ?string $stationFilter = null): int
    {
        if (!$this->hasTenantTable($table) || !$this->hasColumn($table, 'status')) {
            return 0;
        }

        $query = DB::table($table)
            ->where('tenant_id', $tenantId)
            ->whereIn('status', $statuses)
            ->when($this->hasColumn($table, $dateColumn), fn ($query) => $query->whereBetween($dateColumn, [$startDate, $endDate]));

        $this->applyStationFilter($query, $table, $stationFilter);

        return (int) $query->count();
    }

    private function overdueServiceCount(string $tenantId): int
    {
        if (!$this->hasTenantTable('vehicles') || !$this->hasColumn('vehicles', 'next_maintenance_at')) {
            return 0;
        }

        return (int) DB::table('vehicles')
            ->where('tenant_id', $tenantId)
            ->whereNotNull('next_maintenance_at')
            ->where('next_maintenance_at', '<', now())
            ->count();
    }

    private function expenseAmountByCategory(string $tenantId, string $ownerId, string $ownerColumn, array $categories, Carbon $startDate, Carbon $endDate): float
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount') || !$this->hasColumn('expenses', $ownerColumn)) {
            return 0;
        }

        return (float) DB::table('expenses')
            ->where('tenant_id', $tenantId)
            ->where($ownerColumn, $ownerId)
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expense_date', [$startDate, $endDate]))
            ->when($this->hasColumn('expenses', 'category'), fn ($query) => $query->whereIn('category', $categories))
            ->sum('amount');
    }

    private function applyDateRange($query, string $table, Carbon $startDate, Carbon $endDate): void
    {
        $dateColumn = $this->hasColumn($table, 'received_at') ? 'received_at' : 'created_at';

        if ($this->hasColumn($table, $dateColumn)) {
            $query->whereBetween($dateColumn, [$startDate, $endDate]);
        }
    }

    private function expenseCategoryRows(string $tenantId, Carbon $startDate, Carbon $endDate)
    {
        if (!$this->hasTenantTable('expenses') || !$this->hasColumn('expenses', 'amount') || !$this->hasColumn('expenses', 'category')) {
            return collect();
        }

        $labelExpression = $this->hasColumn('expenses', 'custom_category')
            ? "COALESCE(NULLIF(custom_category, ''), category)"
            : 'category';

        return DB::table('expenses')
            ->selectRaw("{$labelExpression} as label, SUM(amount) as total")
            ->where('tenant_id', $tenantId)
            ->when($this->hasColumn('expenses', 'expense_date'), fn ($query) => $query->whereBetween('expense_date', [$startDate, $endDate]))
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(6)
            ->get();
    }

    private function hasTenantTable(string $table): bool
    {
        return Schema::hasTable($table) && Schema::hasColumn($table, 'tenant_id');
    }

    private function hasColumn(string $table, string $column): bool
    {
        return Schema::hasTable($table) && Schema::hasColumn($table, $column);
    }

    private function routeIfExists(string $name, mixed $parameter = null): ?string
    {
        if (!app('router')->has($name) || !$parameter) {
            return null;
        }

        return route($name, $parameter);
    }
}

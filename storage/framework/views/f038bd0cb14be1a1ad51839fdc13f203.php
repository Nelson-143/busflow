<?php $__env->startSection('title', 'Report Details'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $report = $truckflowReports ?? [];
    $focus = $reportFocus ?? 'executive';
    $currency = $report['currency'] ?? 'TZS';
    $kpis = $report['kpis'] ?? [];
    $charts = $report['charts'] ?? [];
    $reportKey = request('report');
    $vehicles = collect($report['vehicles'] ?? []);
    $trips = collect($report['trips'] ?? []);
    $revenueBreakdown = collect($report['revenue_breakdown'] ?? []);
    $tripStops = collect($report['trip_stops'] ?? []);
    $drivers = collect($report['drivers'] ?? []);
    $driverExpenses = collect($report['driver_expenses'] ?? []);
    $incidents = collect($report['incidents'] ?? []);
    $fuel = collect($report['fuel'] ?? []);
    $maintenance = collect($report['maintenance'] ?? []);
    $maintenanceBreakdown = collect($report['maintenance_breakdown'] ?? []);
    $purchaseOrders = collect($report['purchase_orders'] ?? []);
    $purchaseOrderItems = collect($report['purchase_order_items'] ?? []);
    $partInventory = collect($report['part_inventory'] ?? []);
    $partMovements = collect($report['part_movements'] ?? []);
    $installedParts = collect($report['installed_parts'] ?? []);
    $workshopRequests = collect($report['workshop_requests'] ?? []);
    $expenseBreakdown = collect($report['expense_breakdown'] ?? []);
    $cargo = collect($report['cargo'] ?? []);
    $cargoBreakdown = collect($report['cargo_breakdown'] ?? []);
    $utilization = collect($report['utilization'] ?? []);
    $compliance = collect($report['compliance'] ?? []);
    $insights = collect($report['insights'] ?? []);
    $expenseCategories = collect($charts['expense_categories'] ?? []);
    $vehicleProfit = collect($charts['vehicle_profit'] ?? []);
    $cargoStatus = collect($charts['cargo_status'] ?? []);
    $filters = $report['filters'] ?? [];
    $vehicleFilters = collect($filters['vehicles'] ?? []);
    $stationFilters = collect($filters['stations'] ?? []);
    $selectedVehicle = request('vehicle_id', $filters['vehicle_id'] ?? null);
    $selectedStatus = request('status', $filters['status'] ?? null);
    $selectedStation = request('station', $filters['station'] ?? null);
    $periodStart = request('start_date', $report['start_date'] ?? now()->startOfMonth()->toDateString());
    $periodEnd = request('end_date', $report['end_date'] ?? now()->toDateString());
    $profit = (float) ($kpis['profit'] ?? 0);
    $revenue = (float) ($kpis['revenue'] ?? 0);
    $profitMargin = $revenue > 0 ? ($profit / $revenue) * 100 : 0;

    $defaultReportKey = [
        'executive' => 'executive-dashboard',
        'vehicle' => 'vehicle-profitability',
        'trip' => 'trip-performance',
        'cargo' => 'cargo-movement',
        'fuel' => 'fuel-report',
        'maintenance' => 'maintenance-report',
        'driver' => 'driver-performance',
    ][$focus] ?? 'executive-dashboard';
    $reportKey = $reportKey ?: $defaultReportKey;

    $titles = [
        'executive' => ['title' => 'Executive Report', 'description' => 'Profitability, fleet health, cargo movement and operating risk.'],
        'vehicle' => ['title' => 'Fleet Profitability Report', 'description' => 'Vehicle cost, utilization, maintenance readiness and cost per KM.'],
        'trip' => ['title' => 'Trip Performance Report', 'description' => 'Trip expenses, status, route cost and profit per KM.'],
        'cargo' => ['title' => 'Cargo Movement Report', 'description' => 'Waybill, consignment, manifest and delivery movement.'],
        'fuel' => ['title' => 'Fuel Report', 'description' => 'Fuel spend by vehicle or station and fuel category control.'],
        'maintenance' => ['title' => 'Maintenance Report', 'description' => 'Workshop cost, service readiness and overdue vehicle attention.'],
        'driver' => ['title' => 'Driver Performance Report', 'description' => 'Driver trips, incidents, fuel spend and expense behavior.'],
    ];

    $reportDetails = [
        'executive-dashboard' => ['title' => 'Executive Dashboard', 'description' => 'Revenue, profit, expenses, fleet utilization and operating risk.', 'question' => 'Is the business healthy this period?'],
        'profitability-report' => ['title' => 'Profitability Report', 'description' => 'Vehicle, trip and operating profitability in one management view.', 'question' => 'Where is the company making or losing money?'],
        'financial-summary' => ['title' => 'Financial Summary', 'description' => 'Revenue, expenses, profit margin and outstanding financial exposure.', 'question' => 'What is the financial position for this period?'],
        'revenue-analysis' => ['title' => 'Revenue Analysis', 'description' => 'Revenue trend, customer contribution and period comparison.', 'question' => 'Is revenue improving or slowing down?'],
        'fleet-performance' => ['title' => 'Fleet Performance', 'description' => 'Vehicle utilization, availability, active trips and downtime.', 'question' => 'How well is the fleet being used?'],
        'vehicle-profitability' => ['title' => 'Vehicle Profitability', 'description' => 'Revenue, expenses, maintenance cost and profit by vehicle.', 'question' => 'Which vehicles are profitable or costly?'],
        'vehicle-expenses' => ['title' => 'Vehicle Expenses', 'description' => 'Fuel, maintenance, tyres and direct vehicle operating cost.', 'question' => 'Which vehicles are consuming the most cost?'],
        'tyre-lifecycle' => ['title' => 'Tyre Lifecycle', 'description' => 'Tyre history, replacement readiness and cost impact.', 'question' => 'Which tyre-related costs need attention?'],
        'trip-performance' => ['title' => 'Trip Performance', 'description' => 'Trip status, route movement, delays and cost per KM.', 'question' => 'Which trips need operational attention?'],
        'trip-profitability' => ['title' => 'Trip Profitability', 'description' => 'Trip expenses, allowance, repair cost and profit per KM.', 'question' => 'Which trips are costing too much?'],
        'multi-stop-performance' => ['title' => 'Multi-stop Performance', 'description' => 'Route stop performance and cargo movement by stop.', 'question' => 'How are route stops performing?'],
        'cargo-movement' => ['title' => 'Cargo Movement', 'description' => 'Manifest, waybill, consignment and booking movement.', 'question' => 'Where is cargo in the operation flow?'],
        'delivery-performance' => ['title' => 'Delivery Performance', 'description' => 'Pending, delivered, collected and delayed cargo.', 'question' => 'What cargo still needs delivery or pickup action?'],
        'ltl-performance' => ['title' => 'LTL Performance', 'description' => 'Shared-load performance for individual and small cargo.', 'question' => 'How is shared-load cargo moving?'],
        'fuel-report' => ['title' => 'Fuel Report', 'description' => 'Fuel spend by vehicle or station and category control.', 'question' => 'Where is fuel money going?'],
        'fuel-variance' => ['title' => 'Fuel Variance', 'description' => 'Fuel cost movement and unusual fuel spend patterns.', 'question' => 'Is any fuel spend unusual?'],
        'expense-control' => ['title' => 'Expense Control', 'description' => 'Expense categories, approvals and operating cost leakage.', 'question' => 'Where are expenses leaking?'],
        'maintenance-report' => ['title' => 'Maintenance Report', 'description' => 'Service schedules, workshop costs and vehicle readiness.', 'question' => 'Which vehicles need maintenance action?'],
        'workshop-report' => ['title' => 'Workshop Report', 'description' => 'Repair activity, spare parts and workshop expense impact.', 'question' => 'What is happening in the workshop?'],
        'workshop-inventory' => ['title' => 'Workshop Inventory', 'description' => 'Stock levels, reorder alerts, reserved stock and inventory value.', 'question' => 'Which spare parts are low, reserved or tying up money?'],
        'parts-installation' => ['title' => 'Parts Installation', 'description' => 'Parts installed, vehicle links, job-card links and installation cost.', 'question' => 'What parts were installed and on which vehicles?'],
        'purchase-orders' => ['title' => 'Purchase Orders', 'description' => 'Supplier POs, tax, receiving status and purchase totals.', 'question' => 'What was purchased and from which supplier?'],
        'overdue-service' => ['title' => 'Overdue Service', 'description' => 'Vehicles that need service attention or follow-up.', 'question' => 'Which services are overdue or not planned?'],
        'driver-performance' => ['title' => 'Driver Performance', 'description' => 'Driver trips, fuel spend, incidents and operating behavior.', 'question' => 'Which drivers are performing well?'],
        'driver-expenses' => ['title' => 'Driver Expenses', 'description' => 'Driver-linked fuel, allowance and trip expense patterns.', 'question' => 'Which drivers are linked to higher expenses?'],
        'incident-report' => ['title' => 'Incident Report', 'description' => 'Open incidents, exceptions and operational risk follow-up.', 'question' => 'Where is operational risk showing up?'],
        'forecast-report' => ['title' => 'Forecast Report', 'description' => 'Forward-looking revenue, fleet and cost signals.', 'question' => 'What trend is the business moving toward?'],
        'compliance-report' => ['title' => 'Compliance Report', 'description' => 'Document expiry, readiness and operating compliance.', 'question' => 'What compliance issue needs attention?'],
        'customer-report' => ['title' => 'Customer Report', 'description' => 'Customer revenue, cargo volume and delivery activity.', 'question' => 'Which customers are driving activity?'],
    ];

    $title = $reportDetails[$reportKey] ?? ($titles[$focus] ?? $titles['executive']);
    $periodQuery = request()->only(['start_date', 'end_date', 'vehicle_id', 'status', 'station']);
    $reportQuestion = ($reportDetails[$reportKey]['question'] ?? null) ?: [
        'executive' => 'Is the company making money and where is operating pressure building?',
        'vehicle' => 'Which vehicles are making money, losing money, or consuming too much cost?',
        'trip' => 'Which trips are profitable and which routes are leaking money?',
        'cargo' => 'Where is cargo moving, pending, delivered, or delayed?',
        'fuel' => 'Where is fuel money going and which vehicle or station needs review?',
        'maintenance' => 'Which vehicles need service attention and what is workshop cost doing?',
        'driver' => 'Which drivers are performing well and where are incidents or expenses rising?',
    ][$focus] ?? 'What does this report reveal about the business?';
    $drillPath = [
        'executive' => 'Open a KPI, chart segment or report row to move into the focused report.',
        'vehicle' => 'Click a vehicle to open its full P&L and operational history.',
        'trip' => 'Click a trip number to open the trip control page.',
        'cargo' => 'Click a cargo flow to open the matching operational list.',
        'fuel' => 'Click a vehicle or station row to review the linked vehicle where available.',
        'maintenance' => 'Click a vehicle row to review service, cost and readiness.',
        'driver' => 'Click a driver name to open the full driver profile.',
    ][$focus] ?? 'Click rows to dig deeper.';
    $summaryCards = [
        ['label' => 'Revenue', 'value' => $currency.' '.number_format((float) ($kpis['revenue'] ?? 0)), 'tone' => 'success', 'url' => route('reports.show', ['focus' => 'executive'] + $periodQuery)],
        ['label' => 'Expenses', 'value' => $currency.' '.number_format((float) ($kpis['expenses'] ?? 0)), 'tone' => 'danger', 'url' => route('owner.expenses.index')],
        ['label' => 'Fuel cost', 'value' => $currency.' '.number_format((float) ($kpis['fuel_cost'] ?? 0)), 'tone' => 'indigo', 'url' => route('reports.show', ['focus' => 'fuel'] + $periodQuery)],
        ['label' => 'Net profit', 'value' => $currency.' '.number_format($profit), 'tone' => $profit >= 0 ? 'primary' : 'danger', 'url' => route('reports.show', ['focus' => 'vehicle'] + $periodQuery)],
        ['label' => 'Profit margin', 'value' => number_format($profitMargin, 1).'%', 'tone' => $profitMargin >= 20 ? 'success' : 'warning', 'url' => route('reports.show', ['focus' => 'executive'] + $periodQuery)],
    ];
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Analytics &amp; Reports</div>
                <h2 class="page-title"><?php echo e($title['title']); ?></h2>
                <div class="text-secondary"><?php echo e($title['description']); ?></div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('reports.index', request()->only(['start_date', 'end_date', 'station']))); ?>" class="btn">Back to report explorer</a>
                    <a href="<?php echo e(route('reports.export.excel', ['focus' => $focus, 'report' => $reportKey] + $periodQuery)); ?>" class="btn">CSV</a>
                    <button type="button" class="btn" onclick="window.print()">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="tf-report-cover mb-3">
            <div>
                <div class="subheader">This report answers</div>
                <h3><?php echo e($reportQuestion); ?></h3>
                <div class="text-secondary"><?php echo e($drillPath); ?></div>
            </div>
            <div class="tf-report-period">
                <div class="subheader">Period</div>
                <div class="fw-semibold"><?php echo e(\Illuminate\Support\Carbon::parse($periodStart)->format('M d, Y')); ?> to <?php echo e(\Illuminate\Support\Carbon::parse($periodEnd)->format('M d, Y')); ?></div>
                <div class="text-secondary">Generated <?php echo e(now()->format('M d, Y H:i')); ?></div>
            </div>
        </div>

        <?php if($insights->isNotEmpty()): ?>
            <details class="tf-report-block mb-3" open>
                <summary>
                    <span>Insights &amp; risks</span>
                    <small>Rule-based signals that point to the records worth reviewing first.</small>
                </summary>
                <div class="tf-report-block-body">
                    <div class="row row-cards">
                        <?php $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 col-xl-4">
                                <a href="<?php echo e($insight['url'] ?? '#'); ?>" class="tf-insight-card text-reset text-decoration-none">
                                    <span class="badge bg-<?php echo e($insight['tone'] ?? 'blue'); ?>-lt"><?php echo e($insight['label'] ?? 'Insight'); ?></span>
                                    <h4><?php echo e($insight['title']); ?></h4>
                                    <p><?php echo e($insight['body']); ?></p>
                                    <span class="tf-insight-link">Open supporting report</span>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </details>
        <?php endif; ?>

        <div class="card mb-3 d-print-none">
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('reports.show', $focus)); ?>" class="row g-2 align-items-end">
                    <input type="hidden" name="report" value="<?php echo e($reportKey); ?>">
                    <div class="col-md-2">
                        <label class="form-label">From</label>
                        <input type="date" name="start_date" value="<?php echo e($periodStart); ?>" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">To</label>
                        <input type="date" name="end_date" value="<?php echo e($periodEnd); ?>" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Operating station</label>
                        <select name="station" class="form-select">
                            <option value="">All stations</option>
                            <?php $__currentLoopData = $stationFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stationOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($stationOption['name']); ?>" <?php if($selectedStation === $stationOption['name']): echo 'selected'; endif; ?>><?php echo e($stationOption['label']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Vehicle</label>
                        <select name="vehicle_id" class="form-select">
                            <option value="">All vehicles</option>
                            <?php $__currentLoopData = $vehicleFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($vehicleOption->id); ?>" <?php if((string) $selectedVehicle === (string) $vehicleOption->id): echo 'selected'; endif; ?>><?php echo e($vehicleOption->label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Trip status</label>
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            <?php $__currentLoopData = ['planned', 'loading', 'in_transit', 'arrived', 'delivered', 'completed', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($statusOption); ?>" <?php if($selectedStatus === $statusOption): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $statusOption))); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary">Apply</button>
                    </div>
                </form>
                <div class="form-hint mt-2">Operating station is a lightweight filter. It applies where records carry station, route, stop, vehicle or location context.</div>
            </div>
        </div>

                <?php if($focus === 'executive' && in_array($reportKey, ['executive-dashboard', 'financial-summary', 'forecast-report'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Executive KPI Summary</span>
                            <small>Click any figure to drill into the supporting report.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="row row-cards">
                                <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-sm-6 col-xl-3">
                                        <a href="<?php echo e($card['url']); ?>" class="card card-sm card-link h-100 text-reset text-decoration-none">
                                            <div class="card-body">
                                                <div class="subheader"><?php echo e($card['label']); ?></div>
                                                <div class="h2 mb-0 text-<?php echo e($card['tone']); ?>"><?php echo e($card['value']); ?></div>
                                                <div class="small text-primary mt-2">Drill down</div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </details>

                <?php endif; ?>

                <?php if($focus === 'executive' && in_array($reportKey, ['executive-dashboard', 'financial-summary', 'revenue-analysis', 'forecast-report'], true)): ?>
                    <details class="tf-report-block mb-3" <?php if(in_array($reportKey, ['financial-summary', 'revenue-analysis'], true)): ?> open <?php endif; ?>>
                        <summary>
                            <span>Revenue Source Breakdown</span>
                            <small>Invoices and waybill income behind the revenue total.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Date</th><th>Source</th><th>Reference</th><th>Customer</th><th>Status</th><th class="text-end">Amount</th><th class="text-end">Source record</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $revenueBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($row['report_date'] ? \Illuminate\Support\Carbon::parse($row['report_date'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td><span class="badge bg-blue-lt"><?php echo e($row['source']); ?></span></td>
                                        <td class="fw-semibold"><?php echo e($row['reference']); ?></td>
                                        <td><?php echo e($row['customer']); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-end fw-semibold"><?php echo e($row['currency'] ?: $currency); ?> <?php echo e(number_format((float) $row['amount'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="7" class="text-center text-secondary py-4">Revenue line details appear after invoices or waybills are recorded.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'executive' && in_array($reportKey, ['executive-dashboard', 'revenue-analysis', 'forecast-report'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Trend & Operational Signals</span>
                            <small>Charts for revenue, expense, fleet status and cargo movement.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="row row-cards">
                                <div class="col-xl-8">
                                    <div class="card h-100">
                                        <div class="card-header"><h3 class="card-title">Revenue vs expenses</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfTrendChart"></canvas></div></div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="card h-100">
                                        <div class="card-header"><h3 class="card-title">Fleet status</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfFleetChart"></canvas></div></div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-header"><h3 class="card-title">Top expense categories</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfExpenseChart"></canvas></div></div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-header"><h3 class="card-title">Cargo status</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfCargoChart"></canvas></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'vehicle' && $reportKey === 'fleet-performance'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Fleet Status & Utilization</span>
                            <small>Availability, active fleet and current vehicle locations.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="row row-cards">
                                <div class="col-xl-5">
                                    <div class="card h-100">
                                        <div class="card-header"><h3 class="card-title">Fleet status</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfFleetChart"></canvas></div></div>
                                    </div>
                                </div>
                                <div class="col-xl-7">
                                    <div class="table-responsive">
                                        <table class="table table-vcenter table-striped mb-0">
                                            <thead><tr><th>Location</th><th class="text-end">Vehicles</th><th class="text-end">Available</th></tr></thead>
                                            <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $utilization; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <tr><td class="fw-semibold"><?php echo e($row->location); ?></td><td class="text-end"><?php echo e(number_format($row->total)); ?></td><td class="text-end"><?php echo e(number_format($row->available)); ?></td></tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr><td colspan="3" class="text-center text-secondary py-4">Vehicle location data will appear after vehicle locations are maintained.</td></tr>
                                            <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'vehicle' && in_array($reportKey, ['vehicle-profitability', 'profitability-report'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Vehicle Profitability Chart</span>
                            <small>Click a bar to open the vehicle P&L page.</small>
                        </summary>
                        <div class="tf-report-block-body"><div class="tf-chart-wrap"><canvas id="tfVehicleProfitChart"></canvas></div></div>
                    </details>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Vehicle P&L Statements</span>
                            <small>Revenue minus expense categories gives profit or loss per vehicle.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="tf-pl-grid">
                                <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="tf-pl-card">
                                        <div class="tf-pl-head">
                                            <div>
                                                <a class="fw-semibold" href="<?php echo e(route('owner.vehicles.show', $vehicle['id'])); ?>"><?php echo e($vehicle['name']); ?></a>
                                                <div class="text-secondary"><?php echo e($vehicle['type']); ?> · <?php echo e(number_format($vehicle['trips'])); ?> trips</div>
                                            </div>
                                            <span class="badge bg-<?php echo e(((float) $vehicle['profit']) >= 0 ? 'success' : 'danger'); ?>-lt">
                                                <?php echo e(((float) $vehicle['profit']) >= 0 ? 'Profit' : 'Loss'); ?>

                                            </span>
                                        </div>
                                        <div class="tf-pl-lines">
                                            <div><span>Revenue gained</span><strong class="text-success"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['revenue'])); ?></strong></div>
                                            <div><span>Fuel expense</span><a href="<?php echo e(route('reports.show', ['focus' => 'fuel', 'report' => 'fuel-report'] + $periodQuery)); ?>"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['fuel_cost'])); ?></a></div>
                                            <div><span>Maintenance expense</span><a href="<?php echo e(route('reports.show', ['focus' => 'maintenance', 'report' => 'maintenance-report'] + $periodQuery)); ?>"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['maintenance_cost'])); ?></a></div>
                                            <div><span>Tyre expense</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['tyre_cost'])); ?></strong></div>
                                            <div><span>Other expenses</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) ($vehicle['other_expenses'] ?? 0))); ?></strong></div>
                                            <div class="tf-pl-subtotal"><span>Total expenses</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['expenses'])); ?></strong></div>
                                            <div class="tf-pl-result"><span>Profit / loss</span><strong class="text-<?php echo e(((float) $vehicle['profit']) >= 0 ? 'success' : 'danger'); ?>"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['profit'])); ?></strong></div>
                                        </div>
                                        <div class="tf-pl-foot">
                                            <span>Cost/KM: <?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['cost_per_km'], 2)); ?></span>
                                            <a href="<?php echo e(route('owner.vehicles.show', $vehicle['id'])); ?>">Open full P&L</a>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="tf-empty-report">Vehicle P&L will appear after trips and vehicle expenses are recorded.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'vehicle' && $reportKey === 'vehicle-expenses'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Vehicle Expense Breakdown</span>
                            <small>Rank vehicles by direct operating cost.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle</th><th class="text-end">Fuel</th><th class="text-end">Maintenance</th><th class="text-end">Tyres</th><th class="text-end">Total expenses</th><th class="text-end">Cost/KM</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $vehicles->sortByDesc('expenses'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a class="fw-semibold" href="<?php echo e(route('owner.vehicles.show', $vehicle['id'])); ?>"><?php echo e($vehicle['name']); ?></a><div class="text-secondary"><?php echo e($vehicle['type']); ?></div></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['fuel_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['maintenance_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['tyre_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['expenses'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['cost_per_km'], 2)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">Vehicle expenses will appear after expenses are linked to vehicles.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'vehicle' && in_array($reportKey, ['vehicle-expenses', 'vehicle-profitability', 'profitability-report'], true)): ?>
                    <details class="tf-report-block mb-3" <?php if($reportKey === 'vehicle-expenses'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Vehicle Expense Lines</span>
                            <small>Actual expense records behind vehicle cost totals.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Date</th><th>Category</th><th>Vehicle</th><th>Trip</th><th>Status</th><th>Description</th><th class="text-end">Amount</th><th class="text-end">Source</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $expenseBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($row['expense_date'] ? \Illuminate\Support\Carbon::parse($row['expense_date'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $row['category']))); ?></td>
                                        <td><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e($row['trip_number']); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($row['description'] ?: 'No note', 70)); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($row['currency'] ?: $currency); ?> <?php echo e(number_format((float) $row['amount'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="8" class="text-center text-secondary py-4">Vehicle expense lines appear after expenses are linked to vehicles.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'maintenance' && $reportKey === 'tyre-lifecycle'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Tyre Cost & Replacement Signals</span>
                            <small>Uses tyre-related vehicle expenses until full tyre lifecycle records are expanded.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle</th><th class="text-end">Tyre cost</th><th class="text-end">Trips</th><th class="text-end">Total vehicle cost</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $vehicles->sortByDesc('tyre_cost'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a class="fw-semibold" href="<?php echo e(route('owner.vehicles.show', $vehicle['id'])); ?>"><?php echo e($vehicle['name']); ?></a><div class="text-secondary"><?php echo e($vehicle['type']); ?></div></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['tyre_cost'])); ?></td>
                                        <td class="text-end"><?php echo e(number_format($vehicle['trips'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $vehicle['expenses'])); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">Tyre lifecycle signals will appear after tyre expenses are recorded.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'trip' && $reportKey === 'trip-performance'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Trip Status & Route Performance</span>
                            <small>Open a trip to inspect stops, driver, vehicle and events.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Trip</th><th>Route</th><th>Status</th><th class="text-end">Distance</th><th class="text-end">Expenses</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr><td><a class="fw-semibold" href="<?php echo e(route('dispatcher.trips.show', $trip['id'])); ?>"><?php echo e($trip['number']); ?></a></td><td><?php echo e($trip['route']); ?></td><td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $trip['status']))); ?></span></td><td class="text-end"><?php echo e(number_format((float) $trip['distance'], 1)); ?> km</td><td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['expenses'])); ?></td></tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">Trip performance appears after trips are created.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'trip' && $reportKey === 'trip-profitability'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Trip Profitability Breakdown</span>
                            <small>Open a trip to inspect stops, driver, vehicle and trip events.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="tf-pl-grid">
                                <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="tf-pl-card">
                                        <div class="tf-pl-head">
                                            <div>
                                                <a class="fw-semibold" href="<?php echo e(route('dispatcher.trips.show', $trip['id'])); ?>"><?php echo e($trip['number']); ?></a>
                                                <div class="text-secondary"><?php echo e($trip['route']); ?> · <?php echo e(ucwords(str_replace('_', ' ', $trip['status']))); ?></div>
                                            </div>
                                            <span class="badge bg-<?php echo e(((float) $trip['profit']) >= 0 ? 'success' : 'danger'); ?>-lt"><?php echo e(((float) $trip['profit']) >= 0 ? 'Profit' : 'Loss'); ?></span>
                                        </div>
                                        <div class="tf-pl-lines">
                                            <div><span>Revenue gained</span><strong class="text-success"><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['revenue'])); ?></strong></div>
                                            <div><span>Fuel expense</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['fuel_cost'])); ?></strong></div>
                                            <div><span>Driver allowance</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['driver_allowance'])); ?></strong></div>
                                            <div><span>Repair expense</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['repair_cost'])); ?></strong></div>
                                            <div class="tf-pl-subtotal"><span>Total expenses</span><strong><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['expenses'])); ?></strong></div>
                                            <div class="tf-pl-result"><span>Profit / loss</span><strong class="text-<?php echo e(((float) $trip['profit']) >= 0 ? 'success' : 'danger'); ?>"><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['profit'])); ?></strong></div>
                                        </div>
                                        <div class="tf-pl-foot">
                                            <span><?php echo e(number_format((float) $trip['distance'], 1)); ?> km · <?php echo e($currency); ?> <?php echo e(number_format((float) $trip['profit_per_km'], 2)); ?>/KM</span>
                                            <a href="<?php echo e(route('dispatcher.trips.show', $trip['id'])); ?>">Open trip</a>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="tf-empty-report">Trip P&L appears after trips, revenue and expenses are recorded.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'trip' && $reportKey === 'multi-stop-performance'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Multi-stop Route Review</span>
                            <small>Route-level trip activity with stop completion detail below.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Trip</th><th>Route</th><th>Status</th><th class="text-end">Distance</th><th class="text-end">Cost/KM</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr><td><a class="fw-semibold" href="<?php echo e(route('dispatcher.trips.show', $trip['id'])); ?>"><?php echo e($trip['number']); ?></a></td><td><?php echo e($trip['route']); ?></td><td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $trip['status']))); ?></span></td><td class="text-end"><?php echo e(number_format((float) $trip['distance'], 1)); ?> km</td><td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $trip['profit_per_km'], 2)); ?></td></tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">Multi-stop reporting appears after routed trips are created.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'trip' && in_array($reportKey, ['trip-performance', 'multi-stop-performance'], true)): ?>
                    <details class="tf-report-block mb-3" <?php if($reportKey === 'multi-stop-performance'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Trip Stop Breakdown</span>
                            <small>Each stop shows planned arrival, actual arrival and completion status.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Trip</th><th class="text-end">Order</th><th>Location</th><th>Type</th><th>Status</th><th>Planned</th><th>Actual</th><th>Completed</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $tripStops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a class="fw-semibold" href="<?php echo e(route('dispatcher.trips.show', $stop['trip_id'])); ?>"><?php echo e($stop['trip_number']); ?></a></td>
                                        <td class="text-end"><?php echo e($stop['stop_order']); ?></td>
                                        <td><?php echo e($stop['location']); ?></td>
                                        <td><?php echo e(ucwords(str_replace('_', ' ', $stop['stop_type']))); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $stop['status']))); ?></span></td>
                                        <td><?php echo e($stop['planned_arrival_at'] ? \Illuminate\Support\Carbon::parse($stop['planned_arrival_at'])->format('M d, H:i') : 'Not set'); ?></td>
                                        <td><?php echo e($stop['actual_arrival_at'] ? \Illuminate\Support\Carbon::parse($stop['actual_arrival_at'])->format('M d, H:i') : 'Not reached'); ?></td>
                                        <td><?php echo e($stop['completed_at'] ? \Illuminate\Support\Carbon::parse($stop['completed_at'])->format('M d, H:i') : 'Pending'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="8" class="text-center text-secondary py-4">Stop detail appears after trips have route stops.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'cargo' && in_array($reportKey, ['cargo-movement', 'delivery-performance', 'ltl-performance', 'customer-report'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span><?php echo e($title['title']); ?> Breakdown</span>
                            <small>Review cargo status and open the source operational lists.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="row row-cards">
                                <div class="col-xl-6">
                                    <div class="card h-100">
                                        <div class="card-header"><h3 class="card-title">Cargo status</h3></div>
                                        <div class="card-body"><div class="tf-chart-wrap"><canvas id="tfCargoChart"></canvas></div></div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="table-responsive">
                                            <table class="table table-vcenter table-striped mb-0">
                                                <thead><tr><th>Flow</th><th class="text-end">Created</th><th class="text-end">Delivered</th><th class="text-end">Pending</th></tr></thead>
                                                <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $cargo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <?php
                                                        $cargoUrl = match($row['label']) {
                                                            'Waybills' => route('front-desk.waybills.index'),
                                                            'Enterprise bookings' => route('owner.shipments.index'),
                                                            'Manifests' => route('front-desk.manifests.index'),
                                                            default => route('owner.trips.index'),
                                                        };
                                                    ?>
                                                    <tr>
                                                        <td><a class="fw-semibold" href="<?php echo e($cargoUrl); ?>"><?php echo e($row['label']); ?></a></td>
                                                        <td class="text-end"><a href="<?php echo e($cargoUrl); ?>"><?php echo e(number_format($row['created'])); ?></a></td>
                                                        <td class="text-end"><a href="<?php echo e($cargoUrl); ?>"><?php echo e(number_format($row['delivered'])); ?></a></td>
                                                        <td class="text-end"><a href="<?php echo e($cargoUrl); ?>"><?php echo e(number_format($row['pending'])); ?></a></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr><td colspan="4" class="text-center text-secondary py-4">Cargo movement will appear after waybills, bookings and manifests are created.</td></tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if(in_array($reportKey, ['delivery-performance', 'ltl-performance', 'customer-report'], true)): ?> open <?php endif; ?>>
                        <summary>
                            <span>Cargo Line Breakdown</span>
                            <small>Actual consignments behind cargo movement totals.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Consignment</th><th>Customer</th><th>Destination</th><th>Trip</th><th>Status</th><th class="text-end">Weight</th><th class="text-end">Units</th><th class="text-end">Charge</th><th class="text-end">Source</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $cargoBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($row['consignment_number']); ?></div>
                                            <div class="text-secondary"><?php echo e(ucfirst($row['cargo_owner_type'])); ?> · <?php echo e(\Illuminate\Support\Str::limit($row['description'] ?: 'No description', 48)); ?></div>
                                        </td>
                                        <td><?php echo e($row['customer_name']); ?></td>
                                        <td><?php echo e($row['destination']); ?></td>
                                        <td><?php echo e($row['trip_number']); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['weight_kg'], 2)); ?> kg</td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['quantity_units'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($row['currency'] ?: $currency); ?> <?php echo e(number_format((float) $row['freight_charge'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="9" class="text-center text-secondary py-4">Cargo line details appear after consignments are created.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'fuel' && $reportKey === 'fuel-report'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Fuel Spend Breakdown</span>
                            <small>Click a vehicle row to open the linked vehicle profile.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle / station</th><th class="text-end">Fuel cost</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $fuel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <?php if($row->vehicle_id): ?>
                                                <a href="<?php echo e(route('owner.vehicles.show', $row->vehicle_id)); ?>"><?php echo e($row->label); ?></a>
                                            <?php else: ?>
                                                <?php echo e($row->label); ?>

                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row->total)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="2" class="text-center text-secondary py-4">Fuel report will appear after fuel expenses are logged.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'fuel' && $reportKey === 'fuel-variance'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Fuel Variance by Vehicle or Station</span>
                            <small>Highest fuel spend appears first for review.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle / station</th><th class="text-end">Fuel cost</th><th class="text-end">Share of fuel</th></tr></thead>
                                <tbody>
                                <?php ($fuelTotal = max((float) $fuel->sum('total'), 1)); ?>
                                <?php $__empty_1 = true; $__currentLoopData = $fuel->sortByDesc('total'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php if($row->vehicle_id): ?><a href="<?php echo e(route('owner.vehicles.show', $row->vehicle_id)); ?>"><?php echo e($row->label); ?></a><?php else: ?><?php echo e($row->label); ?><?php endif; ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row->total)); ?></td>
                                        <td class="text-end"><?php echo e(number_format(((float) $row->total / $fuelTotal) * 100, 1)); ?>%</td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="3" class="text-center text-secondary py-4">Fuel variance appears after fuel expenses are logged.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'fuel' && $reportKey === 'expense-control'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Expense Category Control</span>
                            <small>See where operating money is concentrated.</small>
                        </summary>
                        <div class="tf-report-block-body"><div class="tf-chart-wrap"><canvas id="tfExpenseChart"></canvas></div></div>
                    </details>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Top Expense Categories</span>
                            <small>Category totals for the selected period.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Category</th><th class="text-end">Total</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr><td class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $row->label))); ?></td><td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row->total)); ?></td></tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="2" class="text-center text-secondary py-4">Expense categories appear after expenses are logged.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'fuel' && in_array($reportKey, ['fuel-report', 'fuel-variance', 'expense-control'], true)): ?>
                    <details class="tf-report-block mb-3" <?php if($reportKey === 'expense-control'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Expense Line Breakdown</span>
                            <small>Actual expense rows behind the totals, with vehicle and trip context.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Date</th><th>Category</th><th>Vehicle</th><th>Trip</th><th>Status</th><th>Description</th><th class="text-end">Amount</th><th class="text-end">Source</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $expenseBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($row['expense_date'] ? \Illuminate\Support\Carbon::parse($row['expense_date'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $row['category']))); ?></td>
                                        <td><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e($row['trip_number']); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($row['description'] ?: 'No note', 70)); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($row['currency'] ?: $currency); ?> <?php echo e(number_format((float) $row['amount'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="8" class="text-center text-secondary py-4">Expense details appear after expenses are recorded in this period.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'maintenance' && in_array($reportKey, ['maintenance-report', 'workshop-report', 'workshop-inventory', 'parts-installation', 'purchase-orders', 'overdue-service'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span><?php echo e($title['title']); ?> Breakdown</span>
                            <small>Overdue service is highlighted so maintenance can act fast.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle</th><th>Status</th><th>Next service</th><th class="text-end">Cost</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $maintenance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a class="fw-semibold" href="<?php echo e(route('owner.vehicles.show', $row['id'])); ?>"><?php echo e($row['vehicle']); ?></a></td>
                                        <td><span class="badge bg-<?php echo e($row['overdue'] ? 'danger' : 'secondary'); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td><?php echo e($row['next_service'] ? \Illuminate\Support\Carbon::parse($row['next_service'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['cost'])); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="4" class="text-center text-secondary py-4">Maintenance report will appear after vehicle and workshop activity.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Maintenance Cost Breakdown</span>
                            <small>Job-card level detail behind the maintenance total.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Vehicle</th><th>Service</th><th>Status</th><th>Scheduled</th><th class="text-end">Labour</th><th class="text-end">Parts</th><th class="text-end">Total</th><th class="text-end">Job card</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $maintenanceBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e(ucwords(str_replace('_', ' ', $row['service_type']))); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td><?php echo e($row['scheduled_at'] ? \Illuminate\Support\Carbon::parse($row['scheduled_at'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['labor_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['parts_cost'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_cost'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="8" class="text-center text-secondary py-4">No maintenance job-card detail exists for this period.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if(in_array($reportKey, ['workshop-report', 'purchase-orders'], true)): ?> open <?php endif; ?>>
                        <summary>
                            <span>Workshop Purchase Orders</span>
                            <small>Supplier purchases, tax, receipt and PO status for the selected period.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>PO</th><th>Supplier</th><th>Status</th><th>Created</th><th>Received</th><th class="text-end">Subtotal</th><th class="text-end">Tax</th><th class="text-end">Total</th><th class="text-end">Document</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $purchaseOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($row['po_number']); ?></td>
                                        <td><?php echo e($row['supplier_name']); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td><?php echo e($row['created_at'] ? \Illuminate\Support\Carbon::parse($row['created_at'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td><?php echo e($row['received_at'] ? \Illuminate\Support\Carbon::parse($row['received_at'])->format('M d, Y') : 'Not received'); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['subtotal'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['tax_amount'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_amount'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm" target="_blank">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="9" class="text-center text-secondary py-4">No purchase orders were created in this period.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if($reportKey === 'purchase-orders'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Purchase Order Item Breakdown</span>
                            <small>Line items, quantities, received quantities and part costs.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>PO</th><th>Supplier</th><th>Item</th><th>Part No.</th><th>Status</th><th class="text-end">Ordered</th><th class="text-end">Received</th><th class="text-end">Unit Cost</th><th class="text-end">Total</th><th class="text-end">Document</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $purchaseOrderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($row['po_number']); ?></td>
                                        <td><?php echo e($row['supplier_name']); ?></td>
                                        <td><?php echo e($row['item_name']); ?></td>
                                        <td><?php echo e($row['part_number'] ?: '-'); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['quantity_ordered'])); ?></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['quantity_received'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['unit_cost'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_cost'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm" target="_blank">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="10" class="text-center text-secondary py-4">Purchase item details appear after purchase orders have line items.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if($reportKey === 'workshop-inventory'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Workshop Inventory Snapshot</span>
                            <small>Stock on hand, reserved stock, available stock, reorder level and inventory value.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Part</th><th>Category</th><th>Supplier</th><th class="text-end">On hand</th><th class="text-end">Reserved</th><th class="text-end">Available</th><th class="text-end">Reorder</th><th class="text-end">Stock value</th><th>Status</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $partInventory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><div class="fw-semibold"><?php echo e($row['name']); ?></div><div class="text-secondary"><?php echo e($row['part_number'] ?: 'No part number'); ?></div></td>
                                        <td><?php echo e(ucwords(str_replace('_', ' ', $row['category']))); ?></td>
                                        <td><?php echo e($row['supplier_name']); ?></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['current_stock'])); ?></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['reserved_stock'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e(number_format((float) $row['available_stock'])); ?></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['reorder_level'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['stock_value'])); ?></td>
                                        <td><span class="badge bg-<?php echo e($row['needs_reorder'] ? 'danger' : 'success'); ?>-lt"><?php echo e($row['needs_reorder'] ? 'Reorder' : 'OK'); ?></span></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="9" class="text-center text-secondary py-4">Inventory report appears after spare parts are created.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if(in_array($reportKey, ['workshop-report', 'workshop-inventory'], true)): ?> open <?php endif; ?>>
                        <summary>
                            <span>Part Movement Ledger</span>
                            <small>Purchases, installs, returns, adjustments, reservations and removals.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Date</th><th>Movement</th><th>Part</th><th>Vehicle</th><th>Job card</th><th>Reference</th><th class="text-end">Qty</th><th class="text-end">Unit cost</th><th class="text-end">Total</th><th class="text-end">Source</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $partMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($row['created_at'] ? \Illuminate\Support\Carbon::parse($row['created_at'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td><span class="badge bg-blue-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['movement_type']))); ?></span></td>
                                        <td><div class="fw-semibold"><?php echo e($row['part_name']); ?></div><div class="text-secondary"><?php echo e($row['part_number'] ?: 'No part number'); ?></div></td>
                                        <td><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e($row['job_card_number'] ?: '-'); ?></td>
                                        <td><?php echo e($row['reference_number'] ?: '-'); ?></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['quantity'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['unit_cost'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_cost'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="10" class="text-center text-secondary py-4">Part movement details appear after workshop stock moves.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if($reportKey === 'parts-installation'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Parts Installed on Vehicles</span>
                            <small>Installed parts, vehicle links, job card links, odometer and allocated cost.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Installed date</th><th>Part</th><th>Vehicle</th><th>Job card</th><th>Status</th><th class="text-end">Qty</th><th class="text-end">Odometer</th><th class="text-end">Cost</th><th class="text-end">Source</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $installedParts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($row['installation_date'] ? \Illuminate\Support\Carbon::parse($row['installation_date'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td><div class="fw-semibold"><?php echo e($row['part_name']); ?></div><div class="text-secondary"><?php echo e($row['part_number'] ?: 'No part number'); ?></div></td>
                                        <td><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e($row['job_card_number'] ?: '-'); ?></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td class="text-end"><?php echo e(number_format((float) $row['quantity'])); ?></td>
                                        <td class="text-end"><?php echo e($row['installation_odometer'] ? number_format((float) $row['installation_odometer']) : '-'); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['cost_allocated'])); ?></td>
                                        <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="9" class="text-center text-secondary py-4">Parts installation report appears after parts are installed on vehicles.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <details class="tf-report-block mb-3" <?php if($reportKey === 'workshop-report'): ?> open <?php endif; ?>>
                        <summary>
                            <span>Workshop Requests</span>
                            <small>Repair requests, approval status, urgency, installation status and cost.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Request</th><th>Vehicle</th><th>Source</th><th>Urgency</th><th>Status</th><th>Created</th><th>Installed</th><th class="text-end">Parts</th><th class="text-end">Labour</th><th class="text-end">Total</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $workshopRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><div class="fw-semibold"><?php echo e($row['request_number']); ?></div><div class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($row['description'] ?: 'No description', 55)); ?></div></td>
                                        <td><?php echo e($row['vehicle']); ?></td>
                                        <td><?php echo e(ucwords(str_replace('_', ' ', $row['source_type']))); ?></td>
                                        <td><span class="badge bg-<?php echo e(in_array($row['urgency'], ['critical', 'high'], true) ? 'danger' : 'secondary'); ?>-lt"><?php echo e(ucfirst($row['urgency'])); ?></span></td>
                                        <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                        <td><?php echo e($row['created_at'] ? \Illuminate\Support\Carbon::parse($row['created_at'])->format('M d, Y') : 'Not set'); ?></td>
                                        <td><?php echo e($row['installed_at'] ? \Illuminate\Support\Carbon::parse($row['installed_at'])->format('M d, Y') : 'Not installed'); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_parts_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_labor_cost'])); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e($currency); ?> <?php echo e(number_format((float) $row['total_cost'])); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="10" class="text-center text-secondary py-4">Workshop requests appear after maintenance or workshop teams request work.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'maintenance' && $reportKey === 'compliance-report'): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span>Document Expiry & Compliance</span>
                            <small>Vehicle and driver documents that are expired, expiring soon or missing expiry dates.</small>
                        </summary>
                        <div class="tf-report-block-body">
                            <div class="row row-cards mb-3">
                                <div class="col-sm-6 col-xl-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Expired</div><div class="h2 text-danger mb-0"><?php echo e(number_format($compliance->where('status', 'expired')->count())); ?></div></div></div></div>
                                <div class="col-sm-6 col-xl-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Expiring soon</div><div class="h2 text-warning mb-0"><?php echo e(number_format($compliance->where('status', 'expiring_soon')->count())); ?></div></div></div></div>
                                <div class="col-sm-6 col-xl-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Active</div><div class="h2 text-success mb-0"><?php echo e(number_format($compliance->where('status', 'active')->count())); ?></div></div></div></div>
                                <div class="col-sm-6 col-xl-3"><div class="card card-sm"><div class="card-body"><div class="subheader">No expiry date</div><div class="h2 text-secondary mb-0"><?php echo e(number_format($compliance->where('status', 'no_expiry')->count())); ?></div></div></div></div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-vcenter table-striped mb-0">
                                    <thead><tr><th>Owner</th><th>Document</th><th>Expiry</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                                    <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $compliance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php ($statusTone = ['expired' => 'danger', 'expiring_soon' => 'warning', 'active' => 'success'][$row['status']] ?? 'secondary'); ?>
                                        <?php ($ownerUrl = $row['owner_type'] === 'vehicle' ? route('owner.vehicles.show', $row['owner_id']) : route('owner.drivers.show', $row['owner_id'])); ?>
                                        <tr>
                                            <td>
                                                <a class="fw-semibold" href="<?php echo e($ownerUrl); ?>"><?php echo e($row['owner_name']); ?></a>
                                                <div class="text-secondary"><?php echo e(ucfirst($row['owner_type'])); ?></div>
                                            </td>
                                            <td><?php echo e(ucwords(str_replace('_', ' ', $row['type']))); ?></td>
                                            <td>
                                                <?php echo e($row['expiry_date'] ? \Illuminate\Support\Carbon::parse($row['expiry_date'])->format('M d, Y') : 'Not set'); ?>

                                                <?php if($row['days_remaining'] !== null): ?>
                                                    <div class="text-secondary"><?php echo e($row['days_remaining'] < 0 ? abs($row['days_remaining']).' days overdue' : $row['days_remaining'].' days left'); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-<?php echo e($statusTone); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                            <td class="text-end">
                                                <a class="btn btn-sm" href="<?php echo e($ownerUrl); ?>">Open <?php echo e($row['owner_type']); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="5" class="text-center text-secondary py-4">No vehicle or driver compliance documents are recorded yet.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if($focus === 'driver' && in_array($reportKey, ['driver-performance', 'driver-expenses', 'incident-report'], true)): ?>
                    <details class="tf-report-block mb-3" open>
                        <summary>
                            <span><?php echo e($title['title']); ?> Breakdown</span>
                            <small>Click a driver to review profile, assignment and compliance details.</small>
                        </summary>
                        <div class="table-responsive">
                            <table class="table table-vcenter table-striped mb-0">
                                <thead><tr><th>Driver</th><th>Trips</th><th>Status</th><th>Incidents</th><th class="text-end">Fuel</th><th class="text-end">Expenses</th></tr></thead>
                                <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a class="fw-semibold" href="<?php echo e(route('owner.drivers.show', $driver['id'])); ?>"><?php echo e($driver['name']); ?></a></td>
                                        <td><?php echo e(number_format($driver['trips'])); ?></td>
                                        <td><span class="badge bg-blue-lt"><?php echo e(ucwords(str_replace('_', ' ', $driver['status']))); ?></span></td>
                                        <td><?php echo e(number_format($driver['incidents'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $driver['fuel_cost'])); ?></td>
                                        <td class="text-end"><?php echo e($currency); ?> <?php echo e(number_format((float) $driver['expenses'])); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="6" class="text-center text-secondary py-4">Driver performance will appear after assignments and expense logs.</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>

                    <?php if(in_array($reportKey, ['driver-expenses', 'driver-performance'], true)): ?>
                        <details class="tf-report-block mb-3" <?php if($reportKey === 'driver-expenses'): ?> open <?php endif; ?>>
                            <summary>
                                <span>Driver Expense Lines</span>
                                <small>Actual expense rows linked to drivers.</small>
                            </summary>
                            <div class="table-responsive">
                                <table class="table table-vcenter table-striped mb-0">
                                    <thead><tr><th>Date</th><th>Driver</th><th>Category</th><th>Trip</th><th>Status</th><th class="text-end">Amount</th><th class="text-end">Source</th></tr></thead>
                                    <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $driverExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($row['expense_date'] ? \Illuminate\Support\Carbon::parse($row['expense_date'])->format('M d, Y') : 'Not set'); ?></td>
                                            <td class="fw-semibold"><?php echo e($row['driver']); ?></td>
                                            <td><?php echo e(ucwords(str_replace('_', ' ', $row['category']))); ?></td>
                                            <td><?php echo e($row['trip_number']); ?></td>
                                            <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                            <td class="text-end fw-semibold"><?php echo e($row['currency'] ?: $currency); ?> <?php echo e(number_format((float) $row['amount'])); ?></td>
                                            <td class="text-end"><?php if($row['url'] ?? null): ?><a href="<?php echo e($row['url']); ?>" class="btn btn-sm">Open</a><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="7" class="text-center text-secondary py-4">Driver expense lines appear after expenses are linked to drivers.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </details>
                    <?php endif; ?>

                    <?php if(in_array($reportKey, ['incident-report', 'driver-performance'], true)): ?>
                        <details class="tf-report-block mb-3" <?php if($reportKey === 'incident-report'): ?> open <?php endif; ?>>
                            <summary>
                                <span>Incident Line Breakdown</span>
                                <small>Incident reports with driver and trip context.</small>
                            </summary>
                            <div class="table-responsive">
                                <table class="table table-vcenter table-striped mb-0">
                                    <thead><tr><th>Reported</th><th>Type</th><th>Driver</th><th>Trip</th><th>Status</th><th>Message</th></tr></thead>
                                    <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($row['reported_at'] ? \Illuminate\Support\Carbon::parse($row['reported_at'])->format('M d, H:i') : 'Not set'); ?></td>
                                            <td class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $row['incident_type']))); ?></td>
                                            <td><?php echo e($row['driver']); ?></td>
                                            <td><?php echo e($row['trip_number']); ?></td>
                                            <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $row['status']))); ?></span></td>
                                            <td class="text-secondary"><?php echo e(\Illuminate\Support\Str::limit($row['message'] ?: 'No message', 90)); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="6" class="text-center text-secondary py-4">Incident lines appear after driver SOS or exception reports are created.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </details>
                    <?php endif; ?>
                <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('page-styles'); ?>
<style>
.tf-report-cover {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    border: 1px solid var(--tblr-border-color);
    border-radius: 8px;
    background: var(--tblr-bg-surface);
    padding: 1rem 1.15rem;
}
.tf-report-cover h3 {
    margin: .15rem 0 .25rem;
    font-size: 1.08rem;
}
.tf-report-period {
    min-width: 220px;
    text-align: right;
}
.tf-report-block {
    border: 1px solid var(--tblr-border-color);
    border-radius: 8px;
    background: var(--tblr-bg-surface);
    overflow: hidden;
}
.tf-report-block > summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .85rem 1rem;
    cursor: pointer;
    list-style: none;
    border-bottom: 1px solid var(--tblr-border-color);
}
.tf-report-block > summary::-webkit-details-marker { display: none; }
.tf-report-block > summary::after {
    content: '-';
    width: 1.4rem;
    height: 1.4rem;
    border: 1px solid var(--tblr-border-color);
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--tblr-secondary);
    font-weight: 700;
    flex: none;
}
.tf-report-block:not([open]) > summary::after { content: '+'; }
.tf-report-block > summary span {
    font-weight: 700;
}
.tf-report-block > summary small {
    color: var(--tblr-secondary);
    font-weight: 400;
    margin-left: auto;
}
.tf-report-block-body {
    padding: 1rem;
}
.tf-insight-card {
    display: block;
    height: 100%;
    border: 1px solid var(--tblr-border-color);
    border-radius: 8px;
    background: var(--tblr-bg-surface);
    padding: 1rem;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.tf-insight-card:hover {
    border-color: var(--tblr-primary);
    box-shadow: 0 .35rem 1.25rem rgba(15, 23, 42, .08);
}
.tf-insight-card h4 {
    margin: .75rem 0 .35rem;
    font-size: 1rem;
}
.tf-insight-card p {
    min-height: 3.25rem;
    margin: 0 0 .75rem;
    color: var(--tblr-secondary);
}
.tf-insight-link {
    color: var(--tblr-primary);
    font-weight: 600;
    font-size: .85rem;
}
.tf-pl-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}
.tf-pl-card {
    border: 1px solid var(--tblr-border-color);
    border-radius: 8px;
    background: var(--tblr-bg-surface);
    overflow: hidden;
}
.tf-pl-head,
.tf-pl-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .8rem 1rem;
    background: rgba(32, 107, 196, .035);
}
.tf-pl-lines {
    display: grid;
    padding: .5rem 1rem;
}
.tf-pl-lines > div {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .48rem 0;
    border-bottom: 1px solid var(--tblr-border-color);
}
.tf-pl-lines > div:last-child { border-bottom: 0; }
.tf-pl-subtotal {
    font-weight: 700;
    border-top: 1px solid var(--tblr-border-color);
    margin-top: .25rem;
}
.tf-pl-result {
    font-size: 1.02rem;
    font-weight: 800;
}
.tf-pl-foot {
    font-size: .85rem;
    color: var(--tblr-secondary);
}
.tf-empty-report {
    padding: 1rem;
    border: 1px dashed var(--tblr-border-color);
    border-radius: 8px;
    color: var(--tblr-secondary);
}
.tf-chart-wrap { position: relative; min-height: 280px; height: 280px; }
@media (max-width: 768px) {
    .tf-report-cover { display: block; }
    .tf-report-period { text-align: left; min-width: 0; margin-top: 1rem; }
    .tf-report-block > summary { align-items: flex-start; }
    .tf-report-block > summary small { display: none; }
    .tf-pl-grid { grid-template-columns: 1fr; }
    .tf-pl-head,
    .tf-pl-foot { align-items: flex-start; flex-direction: column; }
}
@media print {
    .d-print-none, .btn-list, .sticky-top { display: none !important; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-libraries'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) {
        return;
    }

    const currency = <?php echo json_encode($currency, 15, 512) ?>;
    const labels = <?php echo json_encode(collect($charts['labels'] ?? [])->values(), 15, 512) ?>;
    const revenue = <?php echo json_encode(collect($charts['revenue'] ?? [])->values(), 15, 512) ?>;
    const expenses = <?php echo json_encode(collect($charts['expenses'] ?? [])->values(), 15, 512) ?>;
    const fleet = <?php echo json_encode($charts['fleet_status'] ?? ['available' => 0, 'active' => 0, 'maintenance' => 0]) ?>;
    const expenseCategories = <?php echo json_encode($expenseCategories->values(), 15, 512) ?>;
    const vehicleProfit = <?php echo json_encode($vehicleProfit->values(), 15, 512) ?>;
    const cargoStatus = <?php echo json_encode($cargoStatus->values(), 15, 512) ?>;
    const vehicleUrlTemplate = <?php echo json_encode(route('owner.vehicles.show', '__VEHICLE_ID__'), 512) ?>;
    const moneyTick = (value) => `${currency} ${Number(value).toLocaleString()}`;
    const baseOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } };

    const trend = document.getElementById('tfTrendChart');
    if (trend) {
        new Chart(trend, {
            type: 'line',
            data: { labels, datasets: [
                { label: 'Revenue', data: revenue, borderColor: '#2fb344', backgroundColor: 'rgba(47,179,68,.12)', fill: true, tension: .35 },
                { label: 'Expenses', data: expenses, borderColor: '#d63939', backgroundColor: 'rgba(214,57,57,.08)', fill: true, tension: .35 }
            ] },
            options: { ...baseOptions, interaction: { intersect: false, mode: 'index' }, scales: { y: { beginAtZero: true, ticks: { callback: moneyTick } } } }
        });
    }

    const fleetChart = document.getElementById('tfFleetChart');
    if (fleetChart) {
        new Chart(fleetChart, {
            type: 'doughnut',
            data: { labels: ['Available', 'Active', 'Maintenance'], datasets: [{ data: [fleet.available || 0, fleet.active || 0, fleet.maintenance || 0], backgroundColor: ['#2fb344', '#206bc4', '#f59f00'], borderWidth: 0 }] },
            options: { ...baseOptions, cutout: '68%' }
        });
    }

    const expenseChart = document.getElementById('tfExpenseChart');
    if (expenseChart) {
        new Chart(expenseChart, {
            type: 'bar',
            data: { labels: expenseCategories.map((row) => row.label || 'Other'), datasets: [{ label: 'Expense', data: expenseCategories.map((row) => Number(row.total || 0)), backgroundColor: '#4263eb', borderRadius: 4 }] },
            options: { ...baseOptions, indexAxis: 'y', scales: { x: { beginAtZero: true, ticks: { callback: moneyTick } } } }
        });
    }

    const vehicleProfitChart = document.getElementById('tfVehicleProfitChart');
    if (vehicleProfitChart) {
        new Chart(vehicleProfitChart, {
            type: 'bar',
            data: { labels: vehicleProfit.map((row) => row.label || 'Vehicle'), datasets: [{ label: 'Profit', data: vehicleProfit.map((row) => Number(row.total || 0)), backgroundColor: '#2fb344', borderRadius: 4 }] },
            options: {
                ...baseOptions,
                onClick: (event, elements) => {
                    if (!elements.length) {
                        return;
                    }

                    const vehicle = vehicleProfit[elements[0].index];
                    if (vehicle?.id) {
                        window.location.href = vehicleUrlTemplate.replace('__VEHICLE_ID__', vehicle.id);
                    }
                },
                scales: { y: { ticks: { callback: moneyTick } } }
            }
        });
    }

    const cargoChart = document.getElementById('tfCargoChart');
    if (cargoChart) {
        new Chart(cargoChart, {
            type: 'doughnut',
            data: { labels: cargoStatus.map((row) => String(row.label || 'Unknown').replaceAll('_', ' ')), datasets: [{ data: cargoStatus.map((row) => Number(row.total || 0)), backgroundColor: ['#206bc4', '#2fb344', '#f59f00', '#d63939', '#4263eb', '#ae3ec9'], borderWidth: 0 }] },
            options: { ...baseOptions, cutout: '62%' }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\reports\show.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Analytics & Reports'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $report = $truckflowReports ?? [];
    $filters = $report['filters'] ?? [];
    $stationFilters = collect($filters['stations'] ?? []);
    $selectedStation = request('station', $filters['station'] ?? null);
    $periodStart = request('start_date', $report['start_date'] ?? now()->startOfMonth()->toDateString());
    $periodEnd = request('end_date', $report['end_date'] ?? now()->toDateString());
    $periodQuery = request()->only(['start_date', 'end_date', 'station']);

    $reportSections = [
        'executive' => [
            'label' => 'Executive Reports',
            'icon' => 'ti ti-chart-donut',
            'reports' => [
                ['key' => 'executive-dashboard', 'name' => 'Executive Dashboard', 'description' => 'Revenue, profit, expenses, fleet utilization and operating risk.', 'focus' => 'executive'],
                ['key' => 'profitability-report', 'name' => 'Profitability Report', 'description' => 'Vehicle, trip and operating profitability in one management view.', 'focus' => 'vehicle'],
                ['key' => 'financial-summary', 'name' => 'Financial Summary', 'description' => 'Revenue, expenses, profit margin and outstanding financial exposure.', 'focus' => 'executive'],
                ['key' => 'revenue-analysis', 'name' => 'Revenue Analysis', 'description' => 'Revenue trend, customer contribution and period comparison.', 'focus' => 'executive'],
            ],
        ],
        'fleet' => [
            'label' => 'Fleet Reports',
            'icon' => 'ti ti-truck',
            'reports' => [
                ['key' => 'fleet-performance', 'name' => 'Fleet Performance', 'description' => 'Vehicle utilization, availability, active trips and downtime.', 'focus' => 'vehicle'],
                ['key' => 'vehicle-profitability', 'name' => 'Vehicle Profitability', 'description' => 'Revenue, expenses, maintenance cost and profit by vehicle.', 'focus' => 'vehicle'],
                ['key' => 'vehicle-expenses', 'name' => 'Vehicle Expenses', 'description' => 'Fuel, maintenance, tyres and direct vehicle operating cost.', 'focus' => 'vehicle'],
                ['key' => 'tyre-lifecycle', 'name' => 'Tyre Lifecycle', 'description' => 'Tyre history, replacement readiness and cost impact.', 'focus' => 'maintenance'],
            ],
        ],
        'operations' => [
            'label' => 'Operations Reports',
            'icon' => 'ti ti-route',
            'reports' => [
                ['key' => 'trip-performance', 'name' => 'Trip Performance', 'description' => 'Trip status, route movement, delays and cost per KM.', 'focus' => 'trip'],
                ['key' => 'trip-profitability', 'name' => 'Trip Profitability', 'description' => 'Trip expenses, allowance, repair cost and profit per KM.', 'focus' => 'trip'],
                ['key' => 'multi-stop-performance', 'name' => 'Multi-stop Performance', 'description' => 'Route stop performance and cargo movement by stop.', 'focus' => 'trip'],
            ],
        ],
        'cargo' => [
            'label' => 'Cargo Reports',
            'icon' => 'ti ti-package',
            'reports' => [
                ['key' => 'cargo-movement', 'name' => 'Cargo Movement', 'description' => 'Manifest, waybill, consignment and booking movement.', 'focus' => 'cargo'],
                ['key' => 'delivery-performance', 'name' => 'Delivery Performance', 'description' => 'Pending, delivered, collected and delayed cargo.', 'focus' => 'cargo'],
                ['key' => 'ltl-performance', 'name' => 'LTL Performance', 'description' => 'Shared-load performance for individual and small cargo.', 'focus' => 'cargo'],
            ],
        ],
        'cost' => [
            'label' => 'Fuel & Expense Reports',
            'icon' => 'ti ti-gas-station',
            'reports' => [
                ['key' => 'fuel-report', 'name' => 'Fuel Report', 'description' => 'Fuel spend by vehicle or station and category control.', 'focus' => 'fuel'],
                ['key' => 'fuel-variance', 'name' => 'Fuel Variance', 'description' => 'Fuel cost movement and unusual fuel spend patterns.', 'focus' => 'fuel'],
                ['key' => 'expense-control', 'name' => 'Expense Control', 'description' => 'Expense categories, approvals and operating cost leakage.', 'focus' => 'fuel'],
            ],
        ],
        'maintenance' => [
            'label' => 'Maintenance Reports',
            'icon' => 'ti ti-tools',
            'reports' => [
                ['key' => 'maintenance-report', 'name' => 'Maintenance Report', 'description' => 'Service schedules, workshop costs and vehicle readiness.', 'focus' => 'maintenance'],
                ['key' => 'workshop-report', 'name' => 'Workshop Report', 'description' => 'Repair activity, spare parts and workshop expense impact.', 'focus' => 'maintenance'],
                ['key' => 'overdue-service', 'name' => 'Overdue Service', 'description' => 'Vehicles that need service attention or follow-up.', 'focus' => 'maintenance'],
            ],
        ],
        'workshop_stock' => [
            'label' => 'Workshop & Stock Reports',
            'icon' => 'ti ti-building-warehouse',
            'reports' => [
                ['key' => 'workshop-inventory', 'name' => 'Workshop Inventory', 'description' => 'Stock levels, reorder alerts, reserved stock and inventory value.', 'focus' => 'maintenance'],
                ['key' => 'parts-installation', 'name' => 'Parts Installation', 'description' => 'Parts installed, vehicle links, job-card links and installation cost.', 'focus' => 'maintenance'],
                ['key' => 'purchase-orders', 'name' => 'Purchase Orders', 'description' => 'Supplier POs, tax, receiving status and purchase totals.', 'focus' => 'maintenance'],
            ],
        ],
        'people' => [
            'label' => 'Driver & Incident Reports',
            'icon' => 'ti ti-id-badge-2',
            'reports' => [
                ['key' => 'driver-performance', 'name' => 'Driver Performance', 'description' => 'Driver trips, fuel spend, incidents and operating behavior.', 'focus' => 'driver'],
                ['key' => 'driver-expenses', 'name' => 'Driver Expenses', 'description' => 'Driver-linked fuel, allowance and trip expense patterns.', 'focus' => 'driver'],
                ['key' => 'incident-report', 'name' => 'Incident Report', 'description' => 'Open incidents, exceptions and operational risk follow-up.', 'focus' => 'driver'],
            ],
        ],
        'future' => [
            'label' => 'Forecast & Compliance Reports',
            'icon' => 'ti ti-trending-up',
            'reports' => [
                ['key' => 'forecast-report', 'name' => 'Forecast Report', 'description' => 'Forward-looking revenue, fleet and cost signals.', 'focus' => 'executive'],
                ['key' => 'compliance-report', 'name' => 'Compliance Report', 'description' => 'Document expiry, readiness and operating compliance.', 'focus' => 'maintenance'],
                ['key' => 'customer-report', 'name' => 'Customer Report', 'description' => 'Customer revenue, cargo volume and delivery activity.', 'focus' => 'cargo'],
            ],
        ],
    ];

    $allReports = collect($reportSections)->flatMap(fn ($section) => $section['reports'])->values();
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Analytics center</div>
                <h2 class="page-title">Analytics &amp; Reports</h2>
                <div class="text-secondary">Search, favorite and open focused business reports.</div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('reports.export.excel', $periodQuery)); ?>" class="btn">CSV</a>
                    <button type="button" class="btn" onclick="window.print()">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card tf-report-toolbar mb-3">
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('reports.index')); ?>" class="row g-2 align-items-end">
                    <div class="col-lg-3">
                        <label class="form-label">Search reports</label>
                        <div class="input-icon">
                            <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                            <input type="search" class="form-control" placeholder="Search fuel, vehicle, driver, revenue..." data-report-search>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label">From</label>
                        <input type="date" name="start_date" value="<?php echo e($periodStart); ?>" class="form-control">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label">To</label>
                        <input type="date" name="end_date" value="<?php echo e($periodEnd); ?>" class="form-control">
                    </div>
                    <div class="col-sm-8 col-lg-3">
                        <label class="form-label">Operating station</label>
                        <select name="station" class="form-select">
                            <option value="">All stations</option>
                            <?php $__currentLoopData = $stationFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stationOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($stationOption['name']); ?>" <?php if($selectedStation === $stationOption['name']): echo 'selected'; endif; ?>><?php echo e($stationOption['label']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-lg-2 d-grid">
                        <button class="btn btn-primary">Apply</button>
                    </div>
                </form>
                <div class="form-hint mt-2">Operating station keeps the reports simple without introducing full branch accounting.</div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-3 d-print-none">
                <div class="card sticky-top" style="top: 1rem;">
                    <div class="card-header"><h3 class="card-title">Report Explorer</h3></div>
                    <div class="list-group list-group-flush">
                        <a href="#favoriteReports" class="list-group-item list-group-item-action"><i class="ti ti-star me-2"></i>Favorites</a>
                        <a href="#recentReports" class="list-group-item list-group-item-action"><i class="ti ti-clock me-2"></i>Recently opened</a>
                        <?php $__currentLoopData = $reportSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionKey => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="#section-<?php echo e($sectionKey); ?>" class="list-group-item list-group-item-action"><i class="<?php echo e($section['icon']); ?> me-2"></i><?php echo e($section['label']); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <section class="tf-report-section mb-3" id="favoriteReports" data-dynamic-section>
                    <div class="tf-section-heading">
                        <div><i class="ti ti-star"></i><span>Favorites</span></div>
                        <small class="text-secondary">Your pinned reports on this browser</small>
                    </div>
                    <div class="tf-report-list" data-favorites-list>
                        <div class="tf-empty-row">Star a report to pin it here.</div>
                    </div>
                </section>

                <section class="tf-report-section mb-3" id="recentReports" data-dynamic-section>
                    <div class="tf-section-heading">
                        <div><i class="ti ti-clock"></i><span>Recently Opened</span></div>
                        <small class="text-secondary">Last reports opened from this browser</small>
                    </div>
                    <div class="tf-report-list" data-recent-list>
                        <div class="tf-empty-row">Open a report and it will appear here.</div>
                    </div>
                </section>

                <?php $__currentLoopData = $reportSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionKey => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <details class="tf-report-section mb-3" id="section-<?php echo e($sectionKey); ?>" <?php if($sectionKey === 'workshop_stock' || $loop->first): ?> open <?php endif; ?>>
                        <summary class="tf-section-heading">
                            <div><i class="<?php echo e($section['icon']); ?>"></i><span><?php echo e($section['label']); ?></span></div>
                            <small class="text-secondary"><?php echo e(count($section['reports'])); ?> reports</small>
                        </summary>
                        <div class="tf-report-list">
                            <?php $__currentLoopData = $section['reports']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($url = route('reports.show', ['focus' => $item['focus']] + $periodQuery + ['report' => $item['key']])); ?>
                                <div class="tf-report-row" data-report-row data-key="<?php echo e($item['key']); ?>" data-name="<?php echo e($item['name']); ?>" data-description="<?php echo e($item['description']); ?>" data-url="<?php echo e($url); ?>" data-focus="<?php echo e($item['focus']); ?>">
                                    <button type="button" class="tf-star-btn" data-favorite-toggle aria-label="Favorite <?php echo e($item['name']); ?>"><span data-star-icon>☆</span></button>
                                    <div class="tf-report-main">
                                        <a href="<?php echo e($url); ?>" class="tf-report-name" data-report-open><?php echo e($item['name']); ?></a>
                                        <div class="text-secondary"><?php echo e($item['description']); ?></div>
                                    </div>
                                    <div class="tf-report-meta">
                                        <span data-last-generated>Not opened yet</span>
                                    </div>
                                    <a href="<?php echo e($url); ?>" class="btn btn-sm" data-report-open>Open</a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </details>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div class="alert alert-light border text-secondary" data-no-results hidden>No reports match your search.</div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('page-styles'); ?>
<style>
.tf-report-toolbar { border-radius: 8px; }
.tf-report-section {
    border: 1px solid var(--tblr-border-color);
    border-radius: 8px;
    background: var(--tblr-bg-surface);
    overflow: hidden;
}
.tf-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .85rem 1rem;
    border-bottom: 1px solid var(--tblr-border-color);
    cursor: pointer;
    list-style: none;
}
details > .tf-section-heading::after {
    content: '+';
    width: 1.4rem;
    height: 1.4rem;
    border: 1px solid var(--tblr-border-color);
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: var(--tblr-secondary);
}
details[open] > .tf-section-heading::after { content: '-'; }
.tf-section-heading::-webkit-details-marker { display: none; }
.tf-section-heading > div {
    display: flex;
    align-items: center;
    gap: .55rem;
    font-weight: 700;
}
.tf-report-list { display: grid; }
.tf-report-row {
    display: grid;
    grid-template-columns: 2.25rem minmax(0, 1fr) 10rem auto;
    align-items: center;
    gap: .75rem;
    padding: .7rem 1rem;
    border-bottom: 1px solid var(--tblr-border-color);
}
.tf-report-row:last-child { border-bottom: 0; }
.tf-report-row:hover { background: rgba(32, 107, 196, .035); }
.tf-report-name {
    font-weight: 700;
    color: var(--tblr-body-color);
    text-decoration: none;
}
.tf-report-name:hover { color: var(--tblr-primary); }
.tf-report-main { min-width: 0; }
.tf-report-meta {
    color: var(--tblr-secondary);
    font-size: .8rem;
    text-align: right;
}
.tf-star-btn {
    border: 0;
    background: transparent;
    color: var(--tblr-secondary);
    width: 2rem;
    height: 2rem;
    border-radius: 6px;
    font-size: 1.15rem;
    line-height: 1;
}
.tf-star-btn:hover,
.tf-star-btn.is-active { color: #f59f00; background: rgba(245, 159, 0, .1); }
.tf-empty-row {
    padding: 1rem;
    color: var(--tblr-secondary);
}
@media (max-width: 768px) {
    .tf-report-row { grid-template-columns: 2.25rem minmax(0, 1fr) auto; }
    .tf-report-meta { grid-column: 2 / -1; text-align: left; }
}
@media print {
    .d-print-none, .tf-star-btn, .btn, .tf-report-toolbar { display: none !important; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search = document.querySelector('[data-report-search]');
    const rows = Array.from(document.querySelectorAll('[data-report-row]'));
    const noResults = document.querySelector('[data-no-results]');
    const favoritesList = document.querySelector('[data-favorites-list]');
    const recentList = document.querySelector('[data-recent-list]');
    const favoritesKey = 'truckflow.reportFavorites';
    const recentKey = 'truckflow.reportRecent';

    const getStored = (key) => {
        try {
            return JSON.parse(localStorage.getItem(key) || '[]');
        } catch (error) {
            return [];
        }
    };

    const setStored = (key, value) => localStorage.setItem(key, JSON.stringify(value.slice(0, 8)));
    const favorites = () => getStored(favoritesKey);
    const recent = () => getStored(recentKey);

    function rowData(row) {
        return {
            key: row.dataset.key,
            name: row.dataset.name,
            description: row.dataset.description,
            url: row.dataset.url,
            focus: row.dataset.focus,
        };
    }

    function cloneRow(data, type) {
        const row = document.createElement('div');
        row.className = 'tf-report-row';
        row.innerHTML = `
            <span class="tf-star-btn ${type === 'favorite' ? 'is-active' : ''}">${type === 'favorite' ? '★' : '•'}</span>
            <div class="tf-report-main">
                <a href="${data.url}" class="tf-report-name" data-report-open>${data.name}</a>
                <div class="text-secondary">${data.description}</div>
            </div>
            <div class="tf-report-meta">${data.openedAt ? data.openedAt : 'Pinned report'}</div>
            <a href="${data.url}" class="btn btn-sm" data-report-open>Open</a>
        `;
        row.querySelectorAll('[data-report-open]').forEach((link) => {
            link.addEventListener('click', () => rememberRecent(data));
        });
        return row;
    }

    function rememberRecent(data) {
        const now = new Date().toLocaleString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
        const next = [{ ...data, openedAt: now }, ...recent().filter((item) => item.key !== data.key)];
        setStored(recentKey, next);
    }

    function refreshDynamicLists() {
        const favoriteKeys = favorites();
        const favoriteItems = rows.map(rowData).filter((item) => favoriteKeys.includes(item.key));
        favoritesList.innerHTML = favoriteItems.length ? '' : '<div class="tf-empty-row">Star a report to pin it here.</div>';
        favoriteItems.forEach((item) => favoritesList.appendChild(cloneRow(item, 'favorite')));

        const recentItems = recent();
        recentList.innerHTML = recentItems.length ? '' : '<div class="tf-empty-row">Open a report and it will appear here.</div>';
        recentItems.forEach((item) => recentList.appendChild(cloneRow(item, 'recent')));

        rows.forEach((row) => {
            const active = favoriteKeys.includes(row.dataset.key);
            const star = row.querySelector('[data-favorite-toggle]');
            star.classList.toggle('is-active', active);
            star.querySelector('[data-star-icon]').textContent = active ? '★' : '☆';
        });
    }

    rows.forEach((row) => {
        row.querySelector('[data-favorite-toggle]')?.addEventListener('click', () => {
            const key = row.dataset.key;
            const current = favorites();
            const next = current.includes(key) ? current.filter((item) => item !== key) : [key, ...current];
            setStored(favoritesKey, next);
            refreshDynamicLists();
        });

        row.querySelectorAll('[data-report-open]').forEach((link) => {
            link.addEventListener('click', () => rememberRecent(rowData(row)));
        });
    });

    search?.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        let visible = 0;

        rows.forEach((row) => {
            const haystack = `${row.dataset.name} ${row.dataset.description} ${row.dataset.focus}`.toLowerCase();
            const match = !term || haystack.includes(term);
            row.hidden = !match;
            if (match) visible += 1;
        });

        document.querySelectorAll('details.tf-report-section').forEach((section) => {
            const hasVisibleRows = Array.from(section.querySelectorAll('[data-report-row]')).some((row) => !row.hidden);
            section.hidden = term && !hasVisibleRows;
        });

        if (noResults) {
            noResults.hidden = visible > 0;
        }
    });

    refreshDynamicLists();
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\reports\index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Dispatcher Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dispatcher workspace</div>
                <h2 class="page-title">Operations Control</h2>
                <div class="text-secondary mt-1"><?php echo e(now()->format('M d, Y')); ?> · <?php echo e(auth()->user()->tenant->name ?? 'Your company'); ?></div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo e(route('dispatcher.shipments.create')); ?>" class="btn btn-primary">New booking</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="card tf-hero-card mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-lg">
                        <div class="subheader">Dispatch shift</div>
                        <h2 class="mb-1">Build loads, assign trucks, keep trips moving.</h2>
                        <div class="text-secondary">This page helps you prepare loads, assign trucks, follow trips, approve expenses, and handle service alerts.</div>
                    </div>
                    <div class="col-lg-auto">
                        <div class="btn-list">
                            <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="btn btn-primary">Dispatch manifest</a>
                            <a href="<?php echo e(route('dispatcher.shipments.create')); ?>" class="btn">New truck booking</a>
                            <a href="<?php echo e(route('dispatcher.tracking.index')); ?>" class="btn">Live board</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards mb-3">
            <?php $__currentLoopData = [
                ['label' => 'Active trips', 'value' => $stats['active_trips'], 'route' => route('dispatcher.trips.index'), 'hint' => 'Control board', 'icon' => 'truck'],
                ['label' => 'Pending expenses', 'value' => $stats['pending_expenses'], 'route' => route('dispatcher.expenses.index'), 'hint' => 'Review queue', 'icon' => 'wallet'],
                ['label' => 'Pending bookings', 'value' => $stats['pending_bookings'], 'route' => route('dispatcher.shipments.index', ['status' => 'pending']), 'hint' => 'Need assignment', 'icon' => 'clipboard'],
                ['label' => 'Closed manifests', 'value' => $stats['pending_manifests'], 'route' => route('dispatcher.manifests.index'), 'hint' => 'Ready to dispatch', 'icon' => 'box'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <a href="<?php echo e($stat['route']); ?>" class="card tf-stat-card tf-action-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="subheader"><?php echo e($stat['label']); ?></div>
                                    <div class="h1 mb-1"><?php echo e($stat['value']); ?></div>
                                </div>
                                <span class="tf-icon-box">
                                    <?php if($stat['icon'] === 'truck'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M15 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/><path d="M9 17h6"/></svg>
                                    <?php elseif($stat['icon'] === 'wallet'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v5a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-10"/><path d="M16 14h.01"/></svg>
                                    <?php elseif($stat['icon'] === 'clipboard'): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/></svg>
                                    <?php else: ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7h18"/><path d="M5 7l1 12h12l1 -12"/><path d="M9 11h6"/></svg>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="text-secondary"><?php echo e($stat['hint']); ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="row row-cards">
                    <div class="col-12">
                        <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7h18"/><path d="M5 7l1 12h12l1 -12"/><path d="M9 11h6"/></svg></span>
                                <div><div class="h3 mb-1">Send parcel load</div><div class="text-secondary">Choose a ready load, truck, driver, and departure time.</div></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo e(route('dispatcher.shipments.index', ['status' => 'pending'])); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12"/><path d="M15 5h2a2 2 0 0 1 2 2v12"/><path d="M9 3h6v4h-6z"/><path d="M9 14h6"/><path d="M9 18h6"/></svg></span>
                                <div><div class="h3 mb-1">Assign truck booking</div><div class="text-secondary">Choose a truck and driver for a customer booking.</div></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo e(route('dispatcher.expenses.index')); ?>" class="card tf-action-card">
                            <div class="card-body d-flex gap-3">
                                <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v5a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-10"/><path d="M16 14h.01"/></svg></span>
                                <div><div class="h3 mb-1">Approve expenses</div><div class="text-secondary">Review driver fuel, toll, and repair claims.</div></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <?php
                    $mappedTrip = $activeTrips->first(fn ($trip) => filled($trip->current_location_lat) && filled($trip->current_location_lng));
                    $dashboardMapUrl = $mappedTrip
                        ? 'https://www.openstreetmap.org/export/embed.html?bbox='.
                            ((float) $mappedTrip->current_location_lng - 0.08).','.
                            ((float) $mappedTrip->current_location_lat - 0.08).','.
                            ((float) $mappedTrip->current_location_lng + 0.08).','.
                            ((float) $mappedTrip->current_location_lat + 0.08).
                            '&layer=mapnik&marker='.$mappedTrip->current_location_lat.','.$mappedTrip->current_location_lng
                        : null;
                ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Fleet location map</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.tracking.index')); ?>">Full tracking</a></div>
                    </div>
                    <?php if($mappedTrip): ?>
                        <div class="ratio ratio-21x9">
                            <iframe src="<?php echo e($dashboardMapUrl); ?>" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $activeTrips->filter(fn ($trip) => filled($trip->current_location_lat) && filled($trip->current_location_lng))->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div><div class="fw-semibold"><?php echo e($trip->trip_number); ?> · <?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?></div><div class="text-secondary"><?php echo e($trip->origin_location); ?> to <?php echo e($trip->destination_location); ?></div></div>
                                        <span class="text-secondary small"><?php echo e($trip->last_gps_update_at?->diffForHumans() ?? 'just now'); ?></span>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="card-body text-center py-5">
                            <div class="h3">No active phone locations yet</div>
                            <div class="text-secondary">The map will appear after a driver starts a trip and shares location from the driver screen.</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Live Fleet Board</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.tracking.index')); ?>">Full tracking</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Trip</th>
                                    <th>Route</th>
                                    <th>Crew</th>
                                    <th>Status</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $activeTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo e($trip->trip_number); ?></div>
                                            <div class="text-secondary"><?php echo e($trip->shipmentOrder?->customer?->name ?? 'Customer pending'); ?></div>
                                        </td>
                                        <td><?php echo e($trip->origin_location); ?><br><span class="text-secondary">to <?php echo e($trip->destination_location); ?></span></td>
                                        <td><?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?><br><span class="text-secondary"><?php echo e($trip->driver?->name ?? 'No driver'); ?></span></td>
                                        <td><span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e($trip->status_label); ?></span></td>
                                        <td><a class="btn btn-sm" href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>">Control</a></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No active trips yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header"><h3 class="card-title">Live Alerts</h3></div>
                    <div class="list-group list-group-flush">
                        <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.trips.index')); ?>">
                            <div class="row align-items-center">
                                <div class="col">Delayed trips</div><div class="col-auto"><span class="badge bg-warning-lt"><?php echo e($alerts['delayed']); ?></span></div>
                            </div>
                        </a>
                        <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.tracking.index')); ?>">
                            <div class="row align-items-center">
                                <div class="col">Border and customs holds</div><div class="col-auto"><span class="badge bg-danger-lt"><?php echo e($alerts['border']); ?></span></div>
                            </div>
                        </a>
                        <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.maintenance.index')); ?>">
                            <div class="row align-items-center">
                                <div class="col">Maintenance alerts</div><div class="col-auto"><span class="badge bg-orange-lt"><?php echo e($alerts['maintenance']); ?></span></div>
                            </div>
                        </a>
                        <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.tracking.index')); ?>">
                            <div class="row align-items-center">
                                <div class="col">Open SOS alerts</div><div class="col-auto"><span class="badge bg-danger-lt"><?php echo e($alerts['sos']); ?></span></div>
                            </div>
                        </a>
                        <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.trips.index', ['status' => 'incident'])); ?>">
                            <div class="row align-items-center">
                                <div class="col">Open incidents</div><div class="col-auto"><span class="badge bg-danger-lt"><?php echo e($alerts['incidents']); ?></span></div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Bookings</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.shipments.index', ['status' => 'pending'])); ?>">View all</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $pendingShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.shipments.show', $shipment)); ?>">
                                <div class="fw-semibold"><?php echo e($shipment->order_number); ?> · <?php echo e($shipment->customer?->name); ?></div>
                                <div class="text-secondary"><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No bookings waiting for assignment.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Closed Manifests</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.manifests.index')); ?>">Dispatch queue</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $pendingManifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.manifests.index')); ?>">
                                <div class="fw-semibold"><?php echo e($manifest->manifest_number); ?> · <?php echo e($manifest->waybills_count); ?> packages</div>
                                <div class="text-secondary"><?php echo e($manifest->origin_location); ?> to <?php echo e($manifest->destination_location); ?></div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No closed manifests waiting.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\dashboard.blade.php ENDPATH**/ ?>
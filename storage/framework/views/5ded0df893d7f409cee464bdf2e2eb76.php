<?php $__env->startSection('title', 'Owner Tracking'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $locatedTrips = $activeTrips->filter(fn ($trip) => $trip->current_location_lat && $trip->current_location_lng)->values();
    $mapTrip = $locatedTrips->first();
?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Assignment Board</h2>
                <div class="text-secondary">See what is moving, what is ready for dispatch, and what still needs assignment.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Estimated Vehicle Location</h3>
                        <div class="card-actions text-secondary">Based on latest driver phone GPS update</div>
                    </div>
                    <div class="card-body">
                        <?php if($mapTrip): ?>
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="ratio ratio-21x9 rounded overflow-hidden border">
                                        <iframe
                                            src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo e((float) $mapTrip->current_location_lng - 0.03); ?>%2C<?php echo e((float) $mapTrip->current_location_lat - 0.03); ?>%2C<?php echo e((float) $mapTrip->current_location_lng + 0.03); ?>%2C<?php echo e((float) $mapTrip->current_location_lat + 0.03); ?>&layer=mapnik&marker=<?php echo e($mapTrip->current_location_lat); ?>%2C<?php echo e($mapTrip->current_location_lng); ?>"
                                            style="border:0"
                                            loading="lazy"
                                            title="Estimated vehicle location">
                                        </iframe>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="subheader">Showing</div>
                                    <div class="h2 mb-1"><?php echo e($mapTrip->vehicle?->registration_number ?? $mapTrip->trip_number); ?></div>
                                    <div class="text-secondary"><?php echo e($mapTrip->origin_location); ?> to <?php echo e($mapTrip->destination_location); ?></div>
                                    <div class="mt-3 text-secondary">Last update: <?php echo e($mapTrip->last_gps_update_at?->diffForHumans() ?? 'not recorded'); ?></div>
                                    <div class="text-secondary">Coordinates: <?php echo e(number_format((float) $mapTrip->current_location_lat, 6)); ?>, <?php echo e(number_format((float) $mapTrip->current_location_lng, 6)); ?></div>
                                    <div class="btn-list mt-3">
                                        <a class="btn btn-primary" href="<?php echo e(route('dispatcher.trips.show', $mapTrip)); ?>">Open trip</a>
                                        <a class="btn" target="_blank" href="https://www.openstreetmap.org/?mlat=<?php echo e($mapTrip->current_location_lat); ?>&mlon=<?php echo e($mapTrip->current_location_lng); ?>#map=13/<?php echo e($mapTrip->current_location_lat); ?>/<?php echo e($mapTrip->current_location_lng); ?>">Open map</a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-secondary text-center py-4">No active trip has shared phone GPS yet.</div>
                        <?php endif; ?>
                    </div>
                    <?php if($locatedTrips->count() > 1): ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $locatedTrips->skip(1)->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="list-group-item list-group-item-action" href="<?php echo e(route('dispatcher.trips.show', $trip)); ?>">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div><div class="fw-semibold"><?php echo e($trip->vehicle?->registration_number ?? $trip->trip_number); ?></div><div class="text-secondary"><?php echo e($trip->origin_location); ?> to <?php echo e($trip->destination_location); ?></div></div>
                                        <div class="text-secondary"><?php echo e($trip->last_gps_update_at?->diffForHumans() ?? 'No time'); ?></div>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Active Trips</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Trip</th><th>Route</th><th>Crew</th><th>Load</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $activeTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><div class="fw-semibold"><?php echo e($trip->trip_number); ?></div><div class="text-secondary"><?php echo e($trip->last_gps_update_at?->format('M d, H:i') ?? 'No GPS yet'); ?></div></td>
                                    <td><?php echo e($trip->origin_location); ?><br><span class="text-secondary"><?php echo e($trip->destination_location); ?></span></td>
                                    <td><?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?><br><span class="text-secondary"><?php echo e($trip->driver?->name ?? 'No driver'); ?></span></td>
                                    <td><?php echo e($trip->load_type_label); ?><div class="text-secondary"><?php echo e($trip->consignments->count()); ?> consignments</div></td>
                                    <td><span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $trip->status)); ?></span><?php if($trip->current_location_lat && $trip->current_location_lng): ?><div class="small text-secondary mt-1">GPS shared</div><?php endif; ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="text-center text-secondary py-5">No active trips.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header"><h3 class="card-title">Manifests Waiting for Dispatch</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Manifest</th><th>Route</th><th>Load</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pendingManifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($manifest->manifest_number); ?></td>
                                    <td><?php echo e($manifest->origin_location); ?><br><span class="text-secondary"><?php echo e($manifest->destination_location); ?></span></td>
                                    <td><?php echo e($manifest->waybills_count); ?> individual<div class="text-secondary"><?php echo e($manifest->shipment_orders_count); ?> enterprise</div></td>
                                    <td><span class="badge bg-<?php echo e($manifest->status_badge); ?>-lt"><?php echo e($manifest->status); ?></span></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-secondary py-4">No manifests waiting.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Unassigned Enterprise Shipments</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.shipments.index', ['status' => 'pending'])); ?>">Assign</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $unassignedEnterprise; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item">
                                <div class="fw-semibold"><?php echo e($shipment->order_number); ?> · <?php echo e($shipment->customer?->name); ?></div>
                                <div class="text-secondary"><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></div>
                                <div class="text-secondary"><?php echo e(number_format((float)$shipment->weight_kg, 2)); ?> kg · <?php echo e($shipment->currency); ?> <?php echo e(number_format((float)($shipment->final_amount ?? $shipment->quoted_amount ?? 0))); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No enterprise shipments waiting.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Individual Cargo Queue</h3>
                        <div class="card-actions"><a href="<?php echo e(route('front-desk.manifests.index')); ?>">Manifest</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $readyWaybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <div class="fw-semibold"><?php echo e($waybill->tracking_number); ?></div>
                                        <div class="text-secondary"><?php echo e($waybill->shipper_name); ?> to <?php echo e($waybill->consignee_name); ?></div>
                                    </div>
                                    <span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt align-self-start"><?php echo e($waybill->status); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No individual cargo waiting.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\operations\tracking.blade.php ENDPATH**/ ?>
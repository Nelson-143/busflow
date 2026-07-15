<?php $__env->startSection('title', $trip->trip_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $latestLat = $trip->current_location_lat ?: $trip->gpsLogs->first()?->lat;
    $latestLng = $trip->current_location_lng ?: $trip->gpsLogs->first()?->lng;
    $hasMapLocation = filled($latestLat) && filled($latestLng);
    $mapUrl = $hasMapLocation
        ? 'https://www.openstreetmap.org/export/embed.html?bbox='.
            ((float) $latestLng - 0.05).','.
            ((float) $latestLat - 0.05).','.
            ((float) $latestLng + 0.05).','.
            ((float) $latestLat + 0.05).
            '&layer=mapnik&marker='.$latestLat.','.$latestLng
        : null;
    $openSos = $trip->sosAlerts->firstWhere('status', 'open');
    $progressPercent = min(100, max(0, (float) $trip->progress_percent));
    $isClosedTrip = in_array($trip->status, ['completed', 'cancelled'], true);
?>
<style>
    .glance-item{padding:6px 16px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .glance-item:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .glance-item{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:10px 0 0;}
        .glance-item:first-child{border-top:0;}
    }
    .sos-banner{border-left:4px solid var(--tblr-danger,#d63939);}
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Trip control</div><h2 class="page-title"><?php echo e($trip->trip_number); ?></h2><div class="text-secondary"><?php echo e($trip->route_stops_label); ?></div></div><div class="col-auto"><a href="<?php echo e(route('dispatcher.trips.index')); ?>" class="btn">All trips</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php if($openSos): ?>
        <div class="alert alert-danger sos-banner d-flex align-items-center justify-content-between mb-3" role="alert">
            <div><strong>SOS alert active</strong> &middot; <?php echo e($openSos->message); ?> &middot; <?php echo e($openSos->created_at->diffForHumans()); ?></div>
            <a href="#sos-alerts" class="btn btn-sm btn-danger">Review</a>
        </div>
    <?php endif; ?>

    
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Status</div>
                    <span class="badge bg-<?php echo e($trip->status_badge); ?>-lt"><?php echo e($trip->status_label); ?></span>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Truck</div>
                    <div class="fw-semibold"><?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?></div>
                    <div class="text-secondary small"><?php echo e(trim(($trip->vehicle?->make ?? '').' '.($trip->vehicle?->model ?? '')) ?: 'Vehicle details pending'); ?></div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Driver</div>
                    <div class="fw-semibold"><?php echo e($trip->driver?->name ?? 'No driver'); ?></div>
                    <div class="text-secondary small"><?php echo e($trip->driver?->phone ?? 'Phone not set'); ?></div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Schedule</div>
                    <div class="fw-semibold"><?php echo e(optional($trip->planned_departure)->format('M d, H:i') ?? 'Open'); ?></div>
                    <div class="text-secondary small">Arrive <?php echo e(optional($trip->planned_arrival)->format('M d, H:i') ?? 'not set'); ?></div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Load type</div>
                    <span class="badge bg-primary-lt"><?php echo e($trip->load_type_label); ?></span>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Consignments</div>
                    <div class="h3 mb-0"><?php echo e($trip->consignments->count()); ?></div>
                </div>


            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Live vehicle location</h3>
                    <div class="card-actions text-secondary small">
                        <?php echo e($trip->last_gps_update_at ? 'Updated '.$trip->last_gps_update_at->diffForHumans() : 'Waiting for driver phone location'); ?>

                    </div>
                </div>
                <?php if($hasMapLocation): ?>
                    <div class="ratio ratio-21x9">
                        <iframe src="<?php echo e($mapUrl); ?>" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="card-body border-top">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Latest position</div><a href="https://www.openstreetmap.org/?mlat=<?php echo e($latestLat); ?>&mlon=<?php echo e($latestLng); ?>#map=12/<?php echo e($latestLat); ?>/<?php echo e($latestLng); ?>" target="_blank" rel="noopener">Open map</a></div>
                            <div class="col-md-4"><div class="subheader">Driver</div><?php echo e($trip->driver?->name ?? 'Not assigned'); ?></div>
                            <div class="col-md-4"><div class="subheader">Vehicle</div><?php echo e($trip->vehicle?->registration_number ?? 'No truck'); ?></div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card-body text-center py-5">
                        <div class="h3">No phone location yet</div>
                        <div class="text-secondary">The map will appear after the driver starts the trip or sends a location update.</div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Route stops</h3>
                    <div class="card-actions"><span class="badge bg-blue-lt"><?php echo e($trip->stops->count()); ?> stops</span></div>
                </div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $trip->stops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">Stop <?php echo e($stop->stop_order); ?> · <?php echo e($stop->location); ?></div>
                                    <div class="text-secondary"><?php echo e($stop->type_label); ?> · <?php echo e($stop->planned_arrival_at?->format('M d, H:i') ?? 'Schedule open'); ?></div>
                                </div>
                                <span class="badge bg-<?php echo e($stop->status_badge); ?>-lt align-self-start"><?php echo e(ucwords($stop->status)); ?></span>
                            </div>
                            <?php if($stop->dropoffConsignments->isNotEmpty()): ?>
                                <div class="row g-2 mt-2">
                                    <?php $__currentLoopData = $stop->dropoffConsignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6">
                                            <div class="border rounded p-2">
                                                <div class="fw-semibold"><?php echo e($consignment->consignment_number); ?></div>
                                                <div class="text-secondary small"><?php echo e($consignment->owner_name); ?> · <?php echo e(number_format((float) $consignment->weight_kg, 2)); ?> kg</div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                            <?php if(!in_array($trip->status, ['completed','cancelled'], true) && !in_array($stop->status, ['completed','skipped'], true)): ?>
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <?php if($stop->status === 'pending'): ?>
                                        <form method="POST" action="<?php echo e(route('dispatcher.trips.stops.status', [$trip, $stop])); ?>">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="arrived">
                                            <button class="btn btn-sm btn-success">Mark reached</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?php echo e(route('dispatcher.trips.stops.status', [$trip, $stop])); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-sm btn-primary">Complete stop</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('dispatcher.trips.stops.status', [$trip, $stop])); ?>" onsubmit="return confirm('Bypass this route stop?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" value="skipped">
                                        <input type="hidden" name="notes" value="Stop bypassed by operations.">
                                        <button class="btn btn-sm">Bypass stop</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No route stops defined yet.</div>
                    <?php endif; ?>
                </div>
                <?php if(!in_array($trip->status, ['delivered', 'completed', 'cancelled'], true)): ?>
                    <form method="POST" action="<?php echo e(route('dispatcher.trips.stops.store', $trip)); ?>" class="card-body border-top">
                        <?php echo csrf_field(); ?>
                        <div class="subheader mb-2">Add intermediate stop</div>
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input name="location" class="form-control" placeholder="Morogoro, Iringa, Dodoma" required>
                            </div>
                            <div class="col-md-4">
                                <input type="datetime-local" name="planned_arrival_at" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <button class="btn w-100">Add stop</button>
                            </div>
                            <div class="col-12">
                                <input name="notes" class="form-control" placeholder="Optional notes for this stop">
                                <div class="form-hint">The stop is inserted before the final destination. Cargo with matching destination is linked to it automatically.</div>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Delivery proof / ePOD</h3>
                    <?php if($trip->proofOfDelivery): ?>
                        <span class="badge bg-success-lt ms-auto">Captured</span>
                    <?php else: ?>
                        <span class="badge bg-secondary-lt ms-auto">Waiting</span>
                    <?php endif; ?>
                </div>
                <?php if($trip->proofOfDelivery): ?>
                    <?php $pod = $trip->proofOfDelivery; ?>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Signed by</div><div class="fw-semibold"><?php echo e($pod->signed_by_name); ?></div><div class="text-secondary small"><?php echo e($pod->signed_by_phone ?: 'Phone not captured'); ?></div></div>
                            <div class="col-md-4"><div class="subheader">Delivery type</div><?php echo e(ucwords(str_replace('_', ' ', $pod->delivery_type))); ?></div>
                            <div class="col-md-4"><div class="subheader">Delivered at</div><?php echo e($pod->delivered_at?->format('M d, Y H:i') ?? 'Not set'); ?></div>
                            <div class="col-md-4"><div class="subheader">Cargo condition</div><?php echo e(ucwords(str_replace('_', ' ', $pod->cargo_condition ?? 'not recorded'))); ?></div>
                            <div class="col-md-8"><div class="subheader">Delivery location</div><?php echo e($pod->delivery_location_name ?: $trip->destination_location); ?></div>
                            <?php if($pod->damage_description): ?>
                                <div class="col-12"><div class="subheader">Exception notes</div><div class="text-secondary"><?php echo e($pod->damage_description); ?></div></div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <?php $__currentLoopData = ['delivery_photo_url' => 'Delivery photo', 'seal_photo_url' => 'Seal photo', 'cargo_photo_url' => 'Cargo photo', 'signer_photo_url' => 'Signer photo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($pod->{$field}): ?>
                                    <a class="btn btn-sm" href="<?php echo e(asset('storage/'.$pod->{$field})); ?>" target="_blank" rel="noopener"><?php echo e($label); ?></a>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card-body text-secondary">No signed proof has been captured for this trip yet.</div>
                <?php endif; ?>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Status Timeline</h3></div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $trip->statusHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item"><div class="row align-items-center"><div class="col"><div class="fw-semibold"><?php echo e(str_replace('_', ' ', $history->status)); ?></div><div class="text-secondary"><?php echo e($history->notes); ?></div></div><div class="col-auto text-secondary"><?php echo e($history->created_at->format('M d, H:i')); ?></div></div></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No status history yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Driver location trail</h3>
                    <div class="card-actions"><span class="badge bg-blue-lt"><?php echo e($trip->gpsLogs->count()); ?> pings</span></div>
                </div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $trip->gpsLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold"><?php echo e($log->recorded_at?->format('M d, H:i') ?? $log->created_at->format('M d, H:i')); ?></div>
                                    <div class="text-secondary">Accuracy <?php echo e($log->accuracy_meters ? number_format((float) $log->accuracy_meters).' m' : 'not reported'); ?> <?php if($log->speed_kmh): ?> &middot; <?php echo e(number_format((float) $log->speed_kmh)); ?> km/h <?php endif; ?></div>
                                </div>
                                <a class="btn btn-sm" target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=<?php echo e($log->lat); ?>&mlon=<?php echo e($log->lng); ?>#map=13/<?php echo e($log->lat); ?>/<?php echo e($log->lng); ?>">Map</a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No GPS pings recorded yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Consignments on this trip</h3>
                    <div class="card-actions"><span class="badge bg-primary-lt"><?php echo e($trip->load_type_label); ?></span></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead><tr><th>Tracking</th><th>Owner</th><th>Consignee</th><th>Load</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $trip->consignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><div class="fw-semibold"><?php echo e($consignment->consignment_number); ?></div><div class="text-secondary"><?php echo e($consignment->tracking_number); ?></div></td>
                                    <td><span class="badge bg-<?php echo e($consignment->cargo_owner_type === 'enterprise' ? 'azure' : 'green'); ?>-lt"><?php echo e($consignment->owner_type_label); ?></span><div class="mt-1"><?php echo e($consignment->owner_name); ?></div></td>
                                    <td><?php echo e($consignment->consignee_name ?: $trip->destination_location); ?><div class="text-secondary"><?php echo e($consignment->dropoffStop?->location ?: $trip->destination_location); ?> · <?php echo e($consignment->consignee_phone); ?></div></td>
                                    <td><?php echo e(number_format((float)$consignment->weight_kg, 2)); ?> kg<div class="text-secondary"><?php echo e($consignment->currency); ?> <?php echo e(number_format((float)$consignment->freight_charge)); ?></div></td>
                                    <td><span class="badge bg-secondary-lt"><?php echo e(ucwords(str_replace('_', ' ', $consignment->status))); ?></span></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="text-center text-secondary py-4">No consignments linked to this trip.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($trip->manifests->isNotEmpty()): ?>
                    <div class="card-body border-top">
                        <div class="subheader mb-2">Manifest grouping</div>
                        <?php $__currentLoopData = $trip->manifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <div><div class="fw-semibold"><?php echo e($manifest->manifest_number); ?></div><div class="text-secondary"><?php echo e($manifest->waybills->count()); ?> consignments scanned</div></div>
                                <span class="badge bg-<?php echo e($manifest->status_badge); ?>-lt align-self-center"><?php echo e($manifest->status); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Trip actions</h3>
                </div>
                <ul class="nav nav-tabs px-3 pt-2" data-bs-toggle="tabs">
                    <?php if (! ($isClosedTrip)): ?>
                        <li class="nav-item"><a href="#tab-reschedule" class="nav-link active" data-bs-toggle="tab">Reschedule</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a href="#tab-status" class="nav-link <?php if($isClosedTrip): ?> active <?php endif; ?>" data-bs-toggle="tab"><?php echo e($isClosedTrip ? 'Refine record' : 'Update movement'); ?></a></li>
                    <?php if (! ($isClosedTrip)): ?>
                        <li class="nav-item"><a href="#tab-reassign" class="nav-link" data-bs-toggle="tab">Reassign</a></li>
                        <li class="nav-item"><a href="#tab-exception" class="nav-link" data-bs-toggle="tab">Record exception</a></li>
                    <?php endif; ?>
                </ul>
                <div class="tab-content">
                    <?php if (! ($isClosedTrip)): ?>
                    <div class="tab-pane active show" id="tab-reschedule">
                        <form method="POST" action="<?php echo e(route('dispatcher.trips.reschedule', $trip)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label required">Departure</label><input type="datetime-local" name="planned_departure" class="form-control" value="<?php echo e($trip->planned_departure?->format('Y-m-d\\TH:i')); ?>" required></div>
                                    <div class="col-md-6"><label class="form-label">Arrival</label><input type="datetime-local" name="planned_arrival" class="form-control" value="<?php echo e($trip->planned_arrival?->format('Y-m-d\\TH:i')); ?>"></div>
                                </div>
                                <div class="mt-3"><label class="form-label required">Reason</label><textarea name="notes" class="form-control" rows="2" required placeholder="Reason for changing the schedule"></textarea></div>
                            </div>
                            <div class="card-footer text-end"><button class="btn">Update schedule</button></div>
                        </form>
                    </div>
                    <?php endif; ?>
                    <div class="tab-pane <?php if($isClosedTrip): ?> active show <?php endif; ?>" id="tab-status">
                        <form method="POST" action="<?php echo e(route('dispatcher.trips.status', $trip)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <div class="mb-3"><label class="form-label">New status</label><select name="status" class="form-select"><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($status); ?>" <?php if($trip->status === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label">Ending odometer</label><input type="number" step="0.01" name="ending_odometer" class="form-control" value="<?php echo e($trip->ending_odometer); ?>"></div>
                                    <div class="col-md-6"><label class="form-label">Fuel liters</label><input type="number" step="0.01" name="fuel_consumed_liters" class="form-control" value="<?php echo e($trip->fuel_consumed_liters); ?>"></div>
                                    <div class="col-12"><div class="alert alert-info mb-0"><?php echo e($isClosedTrip ? 'Use this to refine odometer, fuel, notes, or the final status after review.' : 'Vehicle location comes from the driver phone. Dispatchers only update movement status, odometer, fuel, and notes here.'); ?></div></div>
                                </div>
                                <div class="mt-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary"><?php echo e($isClosedTrip ? 'Save refinement' : 'Update trip'); ?></button></div>
                        </form>
                    </div>
                    <?php if (! ($isClosedTrip)): ?>
                    <div class="tab-pane" id="tab-reassign">
                        <form method="POST" action="<?php echo e(route('dispatcher.trips.reassign', $trip)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <div class="mb-3"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select" required><option value="">Select replacement</option><?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->registration_number); ?> &middot; <?php echo e($vehicle->make); ?> <?php echo e($vehicle->model); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                <div class="mb-3"><label class="form-label">Driver</label><select name="driver_id" class="form-select" required><option value="">Select replacement</option><?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($driver->id); ?>"><?php echo e($driver->name); ?> &middot; <?php echo e($driver->phone); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                <label class="form-label">Reason</label><textarea name="notes" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="card-footer text-end"><button class="btn">Reassign</button></div>
                        </form>
                    </div>
                    <div class="tab-pane" id="tab-exception">
                        <form method="POST" action="<?php echo e(route('dispatcher.trips.exceptions.store', $trip)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label">Type</label><select name="type" class="form-select" required><?php $__currentLoopData = ['breakdown','delivery_refusal','customer_cancellation','permit_issue','damage','delay','other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($type); ?>"><?php echo e(ucwords(str_replace('_',' ', $type))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                    <div class="col-md-6"><label class="form-label">Severity</label><select name="severity" class="form-select"><option value="medium">Medium</option><option value="low">Low</option><option value="high">High</option><option value="critical">Critical</option></select></div>
                                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control" required></textarea></div>
                                    <div class="col-12"><label class="form-label">Photo URLs</label><input name="photos" class="form-control" placeholder="Comma separated URLs"></div>
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-warning">Record exception</button></div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Driver pre-trip report</h3>
                    <?php if($trip->preTripInspection): ?>
                        <div class="card-actions"><span class="badge bg-success-lt">Submitted</span></div>
                    <?php endif; ?>
                </div>
                <?php if($trip->preTripInspection): ?>
                    <?php ($inspection = $trip->preTripInspection); ?>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><div class="subheader">Submitted</div><?php echo e($inspection->submitted_at?->format('M d, H:i') ?? 'Not set'); ?></div>
                            <div class="col-md-4"><div class="subheader">Odometer</div><?php echo e(number_format((float) $inspection->starting_odometer, 1)); ?> km</div>
                            <div class="col-md-4"><div class="subheader">Fuel</div><?php echo e($inspection->fuel_level_percent); ?>%</div>
                        </div>
                        <div class="subheader mb-2">Checklist</div>
                        <div class="row g-2">
                            <?php $__currentLoopData = array_merge($inspection->safety_checks ?? [], $inspection->fluid_light_checks ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $passed): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between border rounded p-2">
                                        <span><?php echo e(ucwords(str_replace('_', ' ', $label))); ?></span>
                                        <span class="badge bg-<?php echo e($passed ? 'success' : 'danger'); ?>-lt"><?php echo e($passed ? 'OK' : 'Check'); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if(!empty($inspection->tire_pressures)): ?>
                            <div class="subheader mt-3 mb-2">Tire readings</div>
                            <div class="row g-2">
                                <?php $__currentLoopData = $inspection->tire_pressures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4"><div class="border rounded p-2"><div class="text-secondary small"><?php echo e(ucwords(str_replace('_', ' ', $label))); ?></div><div class="fw-semibold"><?php echo e($value); ?> PSI</div></div></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($inspection->walkaround_photos)): ?>
                            <div class="subheader mt-3 mb-2">Photos</div>
                            <div class="row g-2">
                                <?php $__currentLoopData = $inspection->walkaround_photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-6"><a href="<?php echo e(asset($photo)); ?>" target="_blank" rel="noopener" class="btn w-100"><?php echo e(ucwords(str_replace('_', ' ', $label))); ?></a></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        <?php if($inspection->notes): ?>
                            <div class="alert alert-info mt-3 mb-0"><?php echo e($inspection->notes); ?></div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="card-body text-secondary">The driver has not submitted the pre-trip checklist yet.</div>
                <?php endif; ?>
            </div>

            <div class="card mb-3" id="sos-alerts">
                <div class="card-header"><h3 class="card-title">SOS alerts</h3></div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $trip->sosAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3"><div class="fw-semibold"><?php echo e($alert->message); ?></div><span class="badge bg-<?php echo e($alert->status === 'open' ? 'danger' : 'success'); ?>-lt"><?php echo e($alert->status); ?></span></div>
                            <div class="text-secondary"><?php echo e($alert->created_at->format('M d, H:i')); ?> &middot; <?php echo e($alert->location_lat); ?>, <?php echo e($alert->location_lng); ?></div>
                            <?php if($alert->status === 'open'): ?>
                                <form method="POST" action="<?php echo e(route('dispatcher.sos.acknowledge', $alert)); ?>" class="mt-2"><?php echo csrf_field(); ?><button class="btn btn-sm btn-danger">Acknowledge</button></form>
                            <?php elseif($alert->status === 'acknowledged'): ?>
                                <form method="POST" action="<?php echo e(route('dispatcher.sos.resolve', $alert)); ?>" class="mt-2 d-flex gap-2"><?php echo csrf_field(); ?><input name="resolution_notes" class="form-control form-control-sm" placeholder="Resolution notes" required><button class="btn btn-sm">Resolve</button></form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No SOS alerts for this trip.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Incident & exception reports</h3></div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $trip->exceptionReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold"><?php echo e(ucwords(str_replace('_',' ', $report->type))); ?></div>
                                    <div class="text-secondary"><?php echo e($report->description); ?></div>
                                    <div class="text-secondary small"><?php echo e($report->created_at->format('M d, H:i')); ?> &middot; <?php echo e($report->location_lat ?: 'No lat'); ?>, <?php echo e($report->location_lng ?: 'No lng'); ?></div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning-lt"><?php echo e($report->severity); ?></span>
                                    <div class="mt-1"><span class="badge bg-<?php echo e($report->status === 'open' ? 'danger' : ($report->status === 'actioned' ? 'blue' : 'success')); ?>-lt"><?php echo e(ucwords($report->status)); ?></span></div>
                                </div>
                            </div>
                            <?php if($report->status === 'open' && in_array($report->type, ['accident','breakdown','theft','fire','other'], true)): ?>
                                <div class="border-top mt-3 pt-3">
                                    <div class="subheader mb-2">Dispatcher review</div>
                                    <form method="POST" action="<?php echo e(route('dispatcher.incidents.repair', $report)); ?>" class="mb-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="create_workshop_request" value="1">
                                        <div class="input-group">
                                            <input name="notes" class="form-control" placeholder="Repair notes, mechanic sent, parts needed" required>
                                            <button class="btn btn-success">Repair on site</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('dispatcher.incidents.transfer', $report)); ?>" class="mb-2">
                                        <?php echo csrf_field(); ?>
                                        <div class="row g-2">
                                            <div class="col-md-4"><select name="vehicle_id" class="form-select" required><option value="">New vehicle</option><?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->registration_number); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                            <div class="col-md-4"><select name="driver_id" class="form-select" required><option value="">New driver</option><?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($driver->id); ?>"><?php echo e($driver->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                            <div class="col-md-4"><input name="notes" class="form-control" placeholder="Transfer reason" required></div>
                                            <div class="col-12 text-end"><button class="btn btn-primary">Transfer cargo</button></div>
                                        </div>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('dispatcher.incidents.terminate', $report)); ?>" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input name="notes" class="form-control" placeholder="Termination and investigation notes" required>
                                        <button class="btn btn-outline-danger">End trip</button>
                                    </form>
                                </div>
                            <?php elseif($report->resolution_notes): ?>
                                <div class="text-secondary mt-2"><?php echo e($report->resolution_notes); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No exceptions recorded.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\trips\show.blade.php ENDPATH**/ ?>
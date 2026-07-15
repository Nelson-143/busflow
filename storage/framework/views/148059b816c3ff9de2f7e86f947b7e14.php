<?php $__env->startSection('title', 'Dispatch Manifests'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">LTL dispatch</div>
                <h2 class="page-title">Closed Vehicle Loads</h2>
                <div class="text-secondary">Send closed individual parcel loads, or add enterprise shipments when you intentionally want a mixed LTL trip.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Manifest</th>
                            <th>Route</th>
                            <th>Consignments</th>
                            <th>Status</th>
                            <th style="min-width:520px">Dispatch</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $manifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($manifest->manifest_number); ?></div>
                                <div class="text-secondary"><?php echo e($manifest->created_at?->format('M d, H:i')); ?></div>
                            </td>
                            <td><?php echo e($manifest->origin_location); ?><br><span class="text-secondary">to <?php echo e($manifest->destination_location); ?></span></td>
                            <td>
                                <div><?php echo e($manifest->waybills_count); ?> individual</div>
                                <div class="text-secondary"><?php echo e($manifest->shipment_orders_count); ?> enterprise</div>
                                <?php if($manifest->vehicle || $manifest->driver): ?>
                                    <div class="small text-secondary mt-1">
                                        <?php echo e($manifest->vehicle?->registration_number ?? 'No truck'); ?> · <?php echo e($manifest->driver?->name ?? 'No driver'); ?>

                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-<?php echo e($manifest->status_badge); ?>-lt"><?php echo e($manifest->status); ?></span></td>
                            <td>
                                <?php if(!in_array($manifest->status, ['dispatched', 'cancelled'], true)): ?>
                                    <form method="POST" action="<?php echo e(route('dispatcher.manifests.shipments.store', $manifest)); ?>" class="row g-2 mb-2">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-md-9">
                                            <select name="shipment_order_id" class="form-select form-select-sm">
                                                <option value="">Add enterprise shipment to this load</option>
                                                <?php $__currentLoopData = $pendingEnterpriseShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($shipment->id); ?>"><?php echo e($shipment->order_number); ?> · <?php echo e($shipment->customer?->name); ?> · <?php echo e($shipment->destination_location); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3"><button class="btn btn-sm w-100">Add</button></div>
                                    </form>
                                <?php endif; ?>
                                <?php if($manifest->shipmentOrders->isNotEmpty()): ?>
                                    <div class="mb-2">
                                        <?php $__currentLoopData = $manifest->shipmentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="small text-secondary"><?php echo e($shipment->order_number); ?> · <?php echo e($shipment->customer?->name); ?> · <?php echo e(number_format((float)$shipment->weight_kg, 2)); ?> kg</div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if($manifest->can_dispatch): ?>
                                    <form method="POST" action="<?php echo e(route('dispatcher.manifests.dispatch', $manifest)); ?>" class="row g-2">
                                        <?php echo csrf_field(); ?>
                                        <div class="col-12"><div class="small text-secondary">Use the assigned truck and driver, or choose a different pair before sending.</div></div>
                                        <div class="col-md-6"><select name="vehicle_id" class="form-select form-select-sm" required><option value="">Vehicle</option><?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($vehicle->id); ?>" <?php if($manifest->vehicle_id === $vehicle->id): echo 'selected'; endif; ?>><?php echo e($vehicle->registration_number); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                        <div class="col-md-6"><select name="driver_id" class="form-select form-select-sm" required><option value="">Driver</option><?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($driver->id); ?>" <?php if($manifest->driver_id === $driver->id): echo 'selected'; endif; ?>><?php echo e($driver->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                                        <div class="col-md-5"><input type="datetime-local" name="planned_departure" class="form-control form-control-sm" required></div>
                                        <div class="col-md-5"><input type="datetime-local" name="planned_arrival" class="form-control form-control-sm"></div>
                                        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Send</button></div>
                                    </form>
                                <?php elseif($manifest->trip): ?>
                                    <a href="<?php echo e(route('dispatcher.trips.show', $manifest->trip)); ?>" class="btn btn-sm">Open <?php echo e($manifest->trip->trip_number); ?></a>
                                <?php else: ?>
                                    <span class="text-secondary">Close the vehicle load before dispatch.</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-5">No manifests found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($manifests->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\manifests\index.blade.php ENDPATH**/ ?>
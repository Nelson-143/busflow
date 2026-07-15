<?php $__env->startSection('title', $waybill->tracking_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $dimensions = collect([$waybill->length_cm, $waybill->width_cm, $waybill->height_cm])
        ->map(fn ($value) => $value ?: '-')
        ->implode(' x ');
?>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Waybill</div>
                <h2 class="page-title"><?php echo e($waybill->tracking_number); ?></h2>
                <div class="text-secondary"><?php echo e($waybill->origin_location); ?> to <?php echo e($waybill->destination_location); ?></div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <?php if($waybill->can_edit_at_front_desk): ?>
                        <a href="<?php echo e(route('front-desk.waybills.edit', $waybill)); ?>" class="btn">Edit</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('front-desk.manifests.create')); ?>" class="btn">Create manifest</a>
                    <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="btn">Load manifest</a>
                    <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="btn btn-outline-primary">Assign truck & driver</a>
                    <a href="<?php echo e(route('tracking.form', ['identifier' => $waybill->tracking_number])); ?>" target="_blank" class="btn">Public tracking</a>
                    <a target="_blank" href="<?php echo e(route('front-desk.waybills.print', [$waybill, 'label'])); ?>" class="btn">Label</a>
                    <a target="_blank" href="<?php echo e(route('front-desk.waybills.print', [$waybill, 'grn'])); ?>" class="btn">GRN</a>
                    <a target="_blank" href="<?php echo e(route('front-desk.waybills.print', [$waybill, 'receipt'])); ?>" class="btn btn-primary">Receipt</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row row-cards">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Receipt and label</h3>
                            <div class="card-subtitle">Details used for customer receipt, label, and branch handling.</div>
                        </div>
                        <div class="card-actions">
                            <span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt">
                                <?php echo e(ucwords(str_replace('_', ' ', $waybill->status))); ?>

                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="subheader">Tracking number</div>
                                <div class="h2 mb-1"><?php echo e($waybill->tracking_number); ?></div>
                                <div class="text-secondary">Barcode: <?php echo e($waybill->barcode); ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="subheader">Route</div>
                                <div class="fw-semibold"><?php echo e($waybill->origin_location); ?></div>
                                <div class="text-secondary">to <?php echo e($waybill->destination_location); ?></div>
                            </div>

                            <div class="col-12">
                                <div class="border rounded p-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="subheader">Sender</div>
                                            <div class="fw-semibold"><?php echo e($waybill->shipper_name); ?></div>
                                            <div class="text-secondary"><?php echo e($waybill->shipper_phone); ?></div>
                                            <?php if($waybill->shipper_email): ?>
                                                <div class="text-secondary"><?php echo e($waybill->shipper_email); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="subheader">Receiver</div>
                                            <div class="fw-semibold"><?php echo e($waybill->consignee_name); ?></div>
                                            <div class="text-secondary"><?php echo e($waybill->consignee_phone); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <h4 class="mb-3">Package</h4>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="subheader">Package name</div>
                                        <div class="fw-semibold"><?php echo e($waybill->package_name ?: 'Not set'); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="subheader">Package value</div>
                                        <div class="fw-semibold"><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->declared_value)); ?></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="subheader">Pieces</div>
                                        <div><?php echo e($waybill->pieces); ?></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="subheader">Weight</div>
                                        <div><?php echo e(number_format((float) $waybill->weight_kg, 2)); ?> kg</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="subheader">Size</div>
                                        <div><?php echo e($dimensions); ?> cm</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="subheader">Fragile</div>
                                        <div><?php echo e($waybill->is_fragile ? 'Yes' : 'No'); ?></div>
                                    </div>
                                    <div class="col-12">
                                        <div class="subheader">Package details</div>
                                        <div class="text-secondary"><?php echo e($waybill->package_description ?: 'No description added.'); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="border rounded p-3">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <div class="subheader">Transport fee</div>
                                            <div class="h2 mb-0"><?php echo e($waybill->currency); ?> <?php echo e(number_format((float) $waybill->amount)); ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="subheader">Payment</div>
                                            <div><?php echo e(str_replace('_', ' ', $waybill->payment_method)); ?></div>
                                            <div class="text-secondary"><?php echo e(ucfirst($waybill->payment_status)); ?></div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="subheader">Payment note</div>
                                            <div class="text-secondary"><?php echo e($waybill->payment_reference ?: 'Not set'); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border rounded p-3">
                                    <div>
                                        <div class="subheader">Pickup OTP</div>
                                        <span class="badge bg-primary-lt"><?php echo e($waybill->collection_otp ?: 'Not set'); ?></span>
                                    </div>
                                    <?php if($waybill->status !== 'delivered'): ?>
                                        <form method="POST" action="<?php echo e(route('front-desk.waybills.collection-otp', $waybill)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button class="btn">Reissue OTP</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Actions</h3>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt">
                            <?php echo e(ucwords(str_replace('_', ' ', $waybill->status))); ?>

                        </span>

                        <?php if($waybill->manifests->isEmpty() && ! in_array($waybill->status, ['delivered', 'cancelled'], true)): ?>
                            <div class="alert alert-info mt-3 mb-0">
                                <div class="fw-semibold">Next step: manifest this waybill.</div>
                                <div class="text-secondary">Create or open a route manifest, scan this tracking number, close the manifest, then assign the truck and driver.</div>
                                <div class="btn-list mt-3">
                                    <a href="<?php echo e(route('front-desk.manifests.create')); ?>" class="btn btn-primary btn-sm">Create manifest</a>
                                    <a href="<?php echo e(route('front-desk.manifests.index')); ?>" class="btn btn-sm">Open manifests</a>
                                </div>
                            </div>
                        <?php elseif($waybill->manifests->isNotEmpty() && ! in_array($waybill->status, ['delivered', 'cancelled'], true)): ?>
                            <div class="alert alert-success mt-3 mb-0">
                                <div class="fw-semibold">Manifested and ready for dispatch control.</div>
                                <div class="text-secondary">Open dispatch assignment to select the vehicle, driver, departure time, and trip details.</div>
                                <div class="mt-3">
                                    <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="btn btn-primary btn-sm">Assign truck & driver</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if(in_array($waybill->status, ['dispatched', 'in_transit', 'out_for_delivery'])): ?>
                            <form method="POST" action="<?php echo e(route('front-desk.waybills.arrive', $waybill)); ?>" class="mt-3">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-outline-primary w-100">Mark arrived at branch</button>
                            </form>
                        <?php endif; ?>

                        <?php if(in_array($waybill->status, ['arrived', 'out_for_delivery', 'unclaimed', 'reminded', 'escalated'])): ?>
                            <div class="mt-3">
                                <a href="<?php echo e(route('front-desk.pickups.show', $waybill)); ?>" class="btn btn-primary w-100">Capture pickup signature</a>
                            </div>
                        <?php endif; ?>

                        <?php if(in_array($waybill->status, ['arrived', 'unclaimed', 'reminded', 'escalated', 'return_initiated'])): ?>
                            <div class="mt-2">
                                <a href="<?php echo e(route('front-desk.unclaimed.index', ['search' => $waybill->tracking_number])); ?>" class="btn btn-outline-warning w-100">Handle unclaimed parcel</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Pickup proof</h3>
                    </div>
                    <div class="card-body">
                        <?php if($waybill->proofOfDelivery): ?>
                            <div class="fw-semibold"><?php echo e($waybill->proofOfDelivery->signed_by_name); ?></div>
                            <div class="text-secondary"><?php echo e(str_replace('_', ' ', $waybill->proofOfDelivery->delivery_type)); ?></div>
                            <div class="text-secondary"><?php echo e($waybill->proofOfDelivery->delivered_at?->format('M d, Y H:i')); ?></div>
                            <div class="text-secondary">Captured by <?php echo e($waybill->proofOfDelivery->capturer?->name ?? 'system'); ?></div>
                        <?php else: ?>
                            <div class="text-secondary">No pickup signature captured yet.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Storage fees</h3>
                    </div>
                    <div class="card-body">
                        <div class="h2 mb-1"><?php echo e($waybill->currency); ?> <?php echo e(number_format($waybill->pending_storage_fees)); ?></div>
                        <div class="text-secondary">Pending balance</div>
                        <?php if($waybill->storage_fee_waived): ?>
                            <span class="badge bg-success-lt mt-2">Fees waived</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Manifests</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $waybill->manifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a class="list-group-item list-group-item-action" href="<?php echo e(route('front-desk.manifests.show', $manifest)); ?>">
                                <?php echo e($manifest->manifest_number); ?>

                                <br>
                                <span class="text-secondary"><?php echo e($manifest->destination_location); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">Not manifested yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Status history</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $waybill->statusHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $history->to_status))); ?></div>
                                    <div class="text-secondary"><?php echo e($history->created_at->format('M d, H:i')); ?></div>
                                </div>
                                <div class="text-secondary"><?php echo e($history->notes ?: 'No notes'); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No status history yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Unclaimed actions</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $waybill->unclaimedLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $log->action))); ?></div>
                                    <div class="text-secondary"><?php echo e($log->action_at->format('M d, H:i')); ?></div>
                                </div>
                                <div class="text-secondary"><?php echo e($log->notes ?: $log->message ?: 'No notes'); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-secondary">No unclaimed actions recorded.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\waybills\show.blade.php ENDPATH**/ ?>
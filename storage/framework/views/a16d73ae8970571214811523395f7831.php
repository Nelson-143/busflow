<?php $__env->startSection('title', 'Vehicle Loading'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Individual parcels</div>
                <h2 class="page-title">Vehicle Loading</h2>
                <div class="text-secondary">Plan a vehicle load, scan only the parcels that physically enter the truck, then dispatch the closed load.</div>
            </div>
            <div class="col-auto">
                <div class="btn-list">
                    <a href="<?php echo e(route('front-desk.waybills.create')); ?>" class="btn">Receive waybill</a>
                    <a href="<?php echo e(route('front-desk.manifests.create')); ?>" class="btn btn-primary">Plan vehicle load</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row row-cards mb-3">
            <div class="col-md-3">
                <a href="<?php echo e(route('front-desk.waybills.create')); ?>" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Start</div>
                        <div class="fw-semibold">Receive waybill</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?php echo e(route('front-desk.manifests.create')); ?>" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Prepare</div>
                        <div class="fw-semibold">Assign truck and driver</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Load</div>
                        <div class="fw-semibold">Scan parcels into truck</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <a href="<?php echo e(route('dispatcher.manifests.index')); ?>" class="card card-sm card-link">
                    <div class="card-body">
                        <div class="subheader">Send</div>
                        <div class="fw-semibold">Dispatch closed load</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Load</th>
                            <th>Route</th>
                            <th>Truck and driver</th>
                            <th>Parcels</th>
                            <th>Status</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $manifests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manifest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo e($manifest->manifest_number); ?></div>
                                    <div class="text-secondary"><?php echo e(optional($manifest->created_at)->format('M d, H:i')); ?></div>
                                </td>
                                <td>
                                    <?php echo e($manifest->origin_location); ?>

                                    <br>
                                    <span class="text-secondary">to <?php echo e($manifest->destination_location); ?></span>
                                </td>
                                <td>
                                    <?php echo e($manifest->vehicle?->registration_number ?? 'No truck'); ?>

                                    <br>
                                    <span class="text-secondary"><?php echo e($manifest->driver?->name ?? 'No driver'); ?></span>
                                </td>
                                <td>
                                    <?php echo e($manifest->waybills_count); ?> loaded
                                    <br>
                                    <span class="text-secondary">Target: <?php echo e($manifest->expected_packages ?: 'no fixed quantity'); ?></span>
                                </td>
                                <td><span class="badge bg-<?php echo e($manifest->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $manifest->status))); ?></span></td>
                                <td><a href="<?php echo e(route('front-desk.manifests.show', $manifest)); ?>" class="btn btn-sm">Open</a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">No vehicle loads have been planned yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($manifests->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\manifests\index.blade.php ENDPATH**/ ?>
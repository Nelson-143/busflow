<?php $__env->startSection('title', $title ?? 'TruckFlow'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">TruckFlow</div>
                <h2 class="page-title"><?php echo e($title ?? 'Operations Dashboard'); ?></h2>
                <div class="text-secondary mt-1">
                    <?php echo e(auth()->user()->tenant->name ?? 'Your company'); ?> · <?php echo e(str_replace('_', ' ', auth()->user()->role)); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Vehicles</div>
                        <div class="h1 mb-0"><?php echo e(auth()->user()->tenant?->vehicles()->count() ?? 0); ?></div>
                        <div class="text-secondary">Fleet records ready</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Drivers</div>
                        <div class="h1 mb-0"><?php echo e(auth()->user()->tenant?->drivers()->count() ?? 0); ?></div>
                        <div class="text-secondary">Driver profiles</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Shipments</div>
                        <div class="h1 mb-0"><?php echo e(auth()->user()->tenant?->shipmentOrders()->count() ?? 0); ?></div>
                        <div class="text-secondary">Customer orders</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="subheader">Trips</div>
                        <div class="h1 mb-0"><?php echo e(auth()->user()->tenant?->trips()->count() ?? 0); ?></div>
                        <div class="text-secondary">Dispatch movements</div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-2">Next Build Area</h3>
                        <p class="text-secondary mb-0">
                            Authentication is now landing users inside the TruckFlow end-user side. From here we can build the real role dashboards and connect each workflow: vehicles, drivers, shipments, trips, tracking, and proof of delivery.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\dashboards\truckflow.blade.php ENDPATH**/ ?>
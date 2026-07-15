<?php $__env->startSection('title', 'Owner Shipments'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Shipment Assignment</h2>
                <div class="text-secondary">Enterprise shipments can move as FTL or join an LTL manifest. Individual waybills wait for manifest dispatch.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards mb-3">
            <?php $__currentLoopData = [
                ['label' => 'Pending enterprise', 'value' => $stats['pending_enterprise'], 'hint' => 'Need trip or manifest'],
                ['label' => 'Ready individual', 'value' => $stats['ready_individual'], 'hint' => 'Waiting for manifest'],
                ['label' => 'Manifested individual', 'value' => $stats['manifested_individual'], 'hint' => 'Grouped for dispatch'],
                ['label' => 'Active consignments', 'value' => $stats['active_consignments'], 'hint' => 'Not yet delivered'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card tf-stat-card">
                        <div class="card-body">
                            <div class="subheader"><?php echo e($stat['label']); ?></div>
                            <div class="h1 mb-1"><?php echo e($stat['value']); ?></div>
                            <div class="text-secondary"><?php echo e($stat['hint']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <form method="GET" class="card mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-10"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search order, tracking, customer, shipper, destination"></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
                </div>
            </div>
        </form>

        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Enterprise Shipments</h3>
                        <div class="card-actions"><a href="<?php echo e(route('dispatcher.shipments.index')); ?>">Dispatcher queue</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Order</th><th>Customer</th><th>Route</th><th>Assignment</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $enterpriseShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><div class="fw-semibold"><?php echo e($shipment->order_number); ?></div><div class="text-secondary"><?php echo e($shipment->measurement_label); ?></div></td>
                                    <td><?php echo e($shipment->customer?->name ?? 'Customer missing'); ?></td>
                                    <td><?php echo e($shipment->origin_location); ?><br><span class="text-secondary"><?php echo e($shipment->destination_location); ?></span></td>
                                    <td>
                                        <?php if($shipment->trips->isNotEmpty()): ?>
                                            <span class="badge bg-success-lt">FTL trip</span>
                                        <?php elseif($shipment->manifests->isNotEmpty()): ?>
                                            <span class="badge bg-primary-lt">LTL manifest</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-lt">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-secondary py-4">No enterprise shipments found.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer"><?php echo e($enterpriseShipments->links()); ?></div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Individual Waybills</h3>
                        <div class="card-actions"><a href="<?php echo e(route('front-desk.waybills.index')); ?>">Front desk queue</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Tracking</th><th>Shipper</th><th>Receiver</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $individualWaybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><div class="fw-semibold"><?php echo e($waybill->tracking_number); ?></div><div class="text-secondary"><?php echo e(number_format((float)$waybill->weight_kg, 2)); ?> kg</div></td>
                                    <td><?php echo e($waybill->shipper_name); ?><br><span class="text-secondary"><?php echo e($waybill->shipper_phone); ?></span></td>
                                    <td><?php echo e($waybill->consignee_name); ?><br><span class="text-secondary"><?php echo e($waybill->destination_location); ?></span></td>
                                    <td><span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e(str_replace('_', ' ', $waybill->status)); ?></span></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-secondary py-4">No individual waybills found.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer"><?php echo e($individualWaybills->links()); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\operations\shipments.blade.php ENDPATH**/ ?>
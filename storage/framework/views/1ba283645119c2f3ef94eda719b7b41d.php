<?php $__env->startSection('title', 'Customer Portal'); ?>
<?php $__env->startSection('heading', $customer->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-xl">
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = [
            ['Pending quotes', $stats['pending_quotes'], 'Review and approve dispatcher pricing'],
            ['Active shipments', $stats['active_shipments'], 'In dispatch or on the road'],
            ['Unpaid invoices', $stats['unpaid_invoices'], 'Awaiting settlement or confirmation'],
            ['Credit available', number_format($stats['credit_available']), 'Based on owner finance settings'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3"><div class="card portal-stat"><div class="card-body"><div class="subheader"><?php echo e($stat[0]); ?></div><div class="h2 mb-2"><?php echo e(is_numeric($stat[1]) ? number_format($stat[1]) : $stat[1]); ?></div><div class="text-secondary small"><?php echo e($stat[2]); ?></div></div></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title">Recent Shipments</h3><?php if($customer->profile?->allow_self_booking): ?><a class="btn btn-primary" href="<?php echo e(route('customer.shipments.create')); ?>">New booking</a><?php endif; ?></div>
                <div class="table-responsive"><table class="table card-table"><thead><tr><th>Order</th><th>Route</th><th>Quote</th><th>Status</th><th></th></tr></thead><tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><?php echo e($shipment->order_number); ?></td><td><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></td><td><span class="badge bg-<?php echo e($shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary')); ?>-lt"><?php echo e($shipment->quote_status); ?></span></td><td><?php echo e(str_replace('_', ' ', $shipment->derived_status)); ?></td><td><a href="<?php echo e(route('customer.shipments.show', $shipment)); ?>">Open</a></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-4">No shipments yet.</td></tr>
                    <?php endif; ?>
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Invoices</h3></div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item"><div class="fw-semibold"><?php echo e($invoice->invoice_number); ?></div><div class="text-secondary"><?php echo e($invoice->currency); ?> <?php echo e(number_format((float) $invoice->total_amount)); ?> · <?php echo e($invoice->status); ?></div></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="list-group-item text-secondary">No invoices available.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('company.customer.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\customer\dashboard.blade.php ENDPATH**/ ?>
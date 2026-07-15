<?php $__env->startSection('title', 'Shipments'); ?>
<?php $__env->startSection('heading', $customer->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-xl">
    <div class="d-flex align-items-center justify-content-between mb-3"><div><div class="page-pretitle">Portal</div><h2 class="page-title">Shipments</h2></div><?php if($customer->profile?->allow_self_booking): ?><a href="<?php echo e(route('customer.shipments.create')); ?>" class="btn btn-primary">New booking</a><?php endif; ?></div>
    <div class="card"><div class="table-responsive"><table class="table card-table"><thead><tr><th>Order</th><th>Route</th><th>Quote</th><th>Amount</th><th>Payment</th><th></th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($shipment->order_number); ?></td><td><?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?></td><td><span class="badge bg-<?php echo e($shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary')); ?>-lt"><?php echo e($shipment->quote_status); ?></span></td><td><?php echo e($shipment->quoted_amount ? $shipment->currency.' '.number_format((float) $shipment->quoted_amount) : 'Awaiting quote'); ?></td><td><?php echo e($shipment->payment_status); ?></td><td><a href="<?php echo e(route('customer.shipments.show', $shipment)); ?>">Open</a></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-secondary py-4">No shipment requests found.</td></tr>
        <?php endif; ?>
    </tbody></table></div></div>
    <div class="mt-3"><?php echo e($shipments->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('company.customer.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\customer\shipments\index.blade.php ENDPATH**/ ?>
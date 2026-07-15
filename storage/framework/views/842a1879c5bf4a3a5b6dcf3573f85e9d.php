<?php $__env->startSection('title', 'Create Invoice'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Finance</div><h2 class="page-title">Create B2B Invoice</h2></div></div></div></div>
<div class="page-body"><div class="container-xl"><?php echo $__env->make('company.finance.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <form method="POST" action="<?php echo e(route('finance.invoices.store')); ?>" class="card"><?php echo csrf_field(); ?>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-12"><label class="form-label required">Shipment order</label><select name="shipment_order_id" class="form-select" required><option value="">Select accepted or delivered shipment</option><?php $__currentLoopData = $shipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($shipment->id); ?>" data-amount="<?php echo e($shipment->final_amount ?: $shipment->quoted_amount); ?>" <?php if(old('shipment_order_id', $selectedShipmentId ?? null) === $shipment->id): echo 'selected'; endif; ?>><?php echo e($shipment->order_number); ?> · <?php echo e($shipment->customer?->name); ?> · <?php echo e($shipment->origin_location); ?> to <?php echo e($shipment->destination_location); ?> · <?php echo e($shipment->currency); ?> <?php echo e(number_format((float) ($shipment->final_amount ?: $shipment->quoted_amount))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="col-md-4"><label class="form-label required">Issue date</label><input type="date" name="issue_date" class="form-control" value="<?php echo e(now()->toDateString()); ?>" required></div>
            <div class="col-md-4"><label class="form-label required">Due date</label><input type="date" name="due_date" class="form-control" value="<?php echo e(now()->addDays(14)->toDateString()); ?>" required></div>
            <div class="col-md-4"><label class="form-label">Subtotal</label><input type="number" step="0.01" name="subtotal" class="form-control" placeholder="Defaults from accepted quote"></div>
            <div class="col-md-4"><label class="form-label">Tax amount</label><input type="number" step="0.01" name="tax_amount" class="form-control" value="0"></div>
        </div></div>
        <div class="card-footer text-end"><button class="btn btn-primary">Create invoice</button></div>
    </form>
</div></div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('page-scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const shipment = document.querySelector('[name="shipment_order_id"]');
    const subtotal = document.querySelector('[name="subtotal"]');
    if (!shipment || !subtotal) return;
    function syncSubtotal() {
        const amount = shipment.selectedOptions[0]?.dataset.amount;
        if (amount && !subtotal.value) subtotal.value = amount;
    }
    shipment.addEventListener('change', syncSubtotal);
    syncSubtotal();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\finance\invoices\create.blade.php ENDPATH**/ ?>
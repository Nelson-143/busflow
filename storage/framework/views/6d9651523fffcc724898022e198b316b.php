<?php $__env->startSection('title', 'Consignment Pickups'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Consignment ePOD</div><h2 class="page-title">Consignment pickup queue</h2><div class="text-secondary">Final receiver signatures are captured here after branch arrival.</div></div><div class="col-auto"><span class="badge bg-success-lt"><?php echo e($completedToday); ?> completed today</span></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <form class="card mb-3" method="GET">
        <div class="card-body"><div class="row g-2"><div class="col-md-10"><input name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search tracking, barcode, consignee or phone"></div><div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div></div></div>
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead><tr><th>Tracking</th><th>Owner</th><th>Consignee</th><th>Load</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $waybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="fw-semibold"><?php echo e($waybill->consignment?->consignment_number ?? $waybill->tracking_number); ?></div><div class="text-secondary"><?php echo e($waybill->destination_location); ?></div></td>
                        <td><?php echo e($waybill->consignment?->owner_name ?? $waybill->shipper_name); ?><div class="text-secondary"><?php echo e($waybill->consignment?->owner_type_label ?? 'Individual'); ?></div></td>
                        <td><?php echo e($waybill->consignee_name); ?><div class="text-secondary"><?php echo e($waybill->consignee_phone); ?></div></td>
                        <td><?php echo e($waybill->pieces); ?> pcs · <?php echo e(number_format((float)$waybill->weight_kg, 2)); ?> kg</td>
                        <td><span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_',' ', $waybill->status))); ?></span></td>
                        <td class="text-end"><a href="<?php echo e(route('front-desk.pickups.show', $waybill)); ?>" class="btn btn-primary">Process pickup</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-5">No consignments are waiting for pickup.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer"><?php echo e($waybills->links()); ?></div>
    </div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\pickups\index.blade.php ENDPATH**/ ?>
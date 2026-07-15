<?php $__env->startSection('title', 'Unclaimed Packages'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Front desk</div>
                <h2 class="page-title">Unclaimed Packages</h2>
                <div class="text-secondary mt-1">Track packages that arrived but have not been picked up, with storage fees optional by company policy.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.front-desk.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php if(isset($errors) && $errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Unclaimed</div><div class="h1 mb-1"><?php echo e($summary['unclaimed']); ?></div><div class="text-secondary">Waiting for pickup</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Return initiated</div><div class="h1 mb-1"><?php echo e($summary['returning']); ?></div><div class="text-secondary">Moving back to sender</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Abandoned</div><div class="h1 mb-1"><?php echo e($summary['abandoned']); ?></div><div class="text-secondary">Needs owner resolution</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Pending storage fees</div><div class="h1 mb-1"><?php echo e(number_format((float) $summary['pending_fees'])); ?></div><div class="text-secondary"><?php echo e($policy['storage_fees_enabled'] ? 'Enabled' : 'Fees disabled'); ?></div></div></div></div>
        </div>

        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md"><input name="search" class="form-control" value="<?php echo e(request('search')); ?>" placeholder="Tracking, shipper, consignee or phone"></div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php $__currentLoopData = ['arrived','unclaimed','reminded','escalated','return_initiated','returned','abandoned']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucwords(str_replace('_', ' ', $status))); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Parties</th>
                            <th>Age</th>
                            <th>Status</th>
                            <th>Fees</th>
                            <th style="min-width:360px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $waybills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $waybill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a class="fw-semibold text-reset" href="<?php echo e(route('front-desk.waybills.show', $waybill)); ?>"><?php echo e($waybill->tracking_number); ?></a>
                                <div class="text-secondary"><?php echo e($waybill->destination_location); ?></div>
                                <div class="text-secondary">Arrived: <?php echo e($waybill->arrived_at?->format('M d, Y') ?? 'Not recorded'); ?></div>
                            </td>
                            <td>
                                <div><?php echo e($waybill->shipper_name); ?> <span class="text-secondary"><?php echo e($waybill->shipper_phone); ?></span></div>
                                <div><?php echo e($waybill->consignee_name); ?> <span class="text-secondary"><?php echo e($waybill->consignee_phone); ?></span></div>
                            </td>
                            <td>
                                <div class="h3 mb-0"><?php echo e($waybill->unclaimed_age_days); ?></div>
                                <div class="text-secondary">days</div>
                            </td>
                            <td><span class="badge bg-<?php echo e($waybill->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $waybill->status))); ?></span></td>
                            <td>
                                <div><?php echo e($waybill->currency); ?> <?php echo e(number_format($waybill->pending_storage_fees)); ?></div>
                                <?php if($waybill->storage_fee_waived): ?><span class="badge bg-success-lt">Waived</span><?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if(in_array($waybill->status, ['arrived','out_for_delivery','reminded','escalated'])): ?>
                                        <form method="POST" action="<?php echo e(route('front-desk.unclaimed.mark', $waybill)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm">Mark unclaimed</button></form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.remind', $waybill)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="recipient" value="consignee"><button class="btn btn-sm">Remind receiver</button></form>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.remind', $waybill)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="recipient" value="both"><button class="btn btn-sm">Remind both</button></form>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.return', $waybill)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-warning">Return</button></form>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.returned', $waybill)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-success">Returned</button></form>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-7">
                                        <form method="POST" action="<?php echo e(route('front-desk.unclaimed.extend', $waybill)); ?>" class="d-flex gap-1">
                                            <?php echo csrf_field(); ?>
                                            <input type="date" name="pickup_deadline_at" class="form-control form-control-sm" required>
                                            <button class="btn btn-sm">Extend</button>
                                        </form>
                                    </div>
                                    <?php if($policy['storage_fees_enabled']): ?>
                                        <div class="col-5">
                                            <form method="POST" action="<?php echo e(route('front-desk.unclaimed.fees', $waybill)); ?>" class="d-flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="days_charged" value="<?php echo e($waybill->unclaimed_age_days); ?>">
                                                <input type="number" step="0.01" name="amount" class="form-control form-control-sm" value="<?php echo e($policy['storage_fee_amount']); ?>">
                                                <button class="btn btn-sm">Fee</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if($waybill->pending_storage_fees > 0): ?>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.fees.waive', $waybill)); ?>" class="mt-2"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-secondary">Waive pending fees</button></form>
                                <?php endif; ?>
                                <?php if(!in_array($waybill->status, ['delivered','returned','abandoned','cancelled'])): ?>
                                    <form method="POST" action="<?php echo e(route('front-desk.unclaimed.abandon', $waybill)); ?>" class="mt-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="resolution" value="written_off">
                                        <input type="hidden" name="notes" value="Marked abandoned after unclaimed package review.">
                                        <button class="btn btn-sm btn-outline-danger">Mark abandoned</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-5">No unclaimed packages match this view.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer"><?php echo e($waybills->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\front-desk\unclaimed\index.blade.php ENDPATH**/ ?>
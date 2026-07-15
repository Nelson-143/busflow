<?php $__env->startSection('header'); ?>
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1"><?php echo e($title); ?></h2>
                <div class="text-muted"><?php echo e($lead->name ?: 'Website visitor'); ?> · <?php echo e($lead->email); ?></div>
            </div>
            <a href="<?php echo e(backpack_url('website-leads')); ?>" class="btn btn-secondary">Back to leads</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="alert alert-danger">Please review the highlighted fields.</div><?php endif; ?>

    <?php
        $statusClass = match ($lead->status) {
            'closed_deal' => 'success',
            'qualified' => 'info',
            'contacted' => 'primary',
            'lost' => 'danger',
            default => 'warning',
        };
    ?>

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="<?php echo e(backpack_url('website-leads/'.$lead->id)); ?>" class="card border-0 shadow-sm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('admin.website-leads.partials.form', ['lead' => $lead], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="card-footer text-right">
                    <button class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h3 class="card-title mb-0">Lead status</h3></div>
                <div class="card-body">
                    <div class="mb-3"><span class="badge badge-<?php echo e($statusClass); ?>"><?php echo e($statuses[$lead->status] ?? \Illuminate\Support\Str::headline($lead->status)); ?></span></div>
                    <form method="POST" action="<?php echo e(backpack_url('website-leads/'.$lead->id.'/status')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <label class="form-label">Move to</label>
                        <select name="status" class="form-control mb-3">
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php if($lead->status === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <label class="form-label">Quick note</label>
                        <textarea name="admin_notes" rows="4" class="form-control mb-3"><?php echo e(old('admin_notes', $lead->admin_notes)); ?></textarea>
                        <button class="btn btn-success w-100">Update status</button>
                    </form>
                    <hr>
                    <div class="small text-muted">Created</div>
                    <div class="mb-2"><?php echo e($lead->created_at?->format('Y-m-d H:i')); ?></div>
                    <div class="small text-muted">Contacted</div>
                    <div class="mb-2"><?php echo e($lead->contacted_at?->format('Y-m-d H:i') ?? 'Not yet'); ?></div>
                    <div class="small text-muted">Closed</div>
                    <div><?php echo e($lead->closed_at?->format('Y-m-d H:i') ?? 'Not closed'); ?></div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\website-leads\show.blade.php ENDPATH**/ ?>
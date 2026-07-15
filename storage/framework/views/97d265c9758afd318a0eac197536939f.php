<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.system-health.partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Cleanup Policies</h3>
        <form method="POST" action="<?php echo e(route('admin.system-health.cleanup.run')); ?>">
            <?php echo csrf_field(); ?>
            <button class="btn btn-primary" onclick="return confirm('Run cleanup for all retention policies?')">Run all cleanup</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Policy</th>
                    <th>Table</th>
                    <th>Retention</th>
                    <th>Total records</th>
                    <th>Pending cleanup</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $policies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><div class="fw-bold"><?php echo e($policy['label']); ?></div><div class="text-muted small">Date column: <?php echo e($policy['date_column']); ?></div></td>
                        <td><?php echo e($policy['table']); ?> <?php if (! ($policy['exists'])): ?><span class="badge bg-secondary ms-1">missing</span><?php endif; ?></td>
                        <td><?php echo e($policy['days']); ?> days</td>
                        <td><?php echo e(number_format($policy['total_records'])); ?></td>
                        <td><span class="badge bg-<?php echo e($policy['pending_cleanup'] ? 'warning' : 'success'); ?>"><?php echo e(number_format($policy['pending_cleanup'])); ?></span></td>
                        <td class="text-end">
                            <form method="POST" action="<?php echo e(route('admin.system-health.cleanup.run', $policy['table'])); ?>">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm" <?php if(!$policy['exists'] || !$policy['pending_cleanup']): echo 'disabled'; endif; ?>>Clean</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\cleanup.blade.php ENDPATH**/ ?>
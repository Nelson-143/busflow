<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.system-health.partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">DB Index Health</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-0">This checks the indexes TruckFlow depends on most for tenant dashboards, tracking, trips, expenses, and reports. It does not create indexes automatically.</div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Table</th>
                    <th>Expected index starts with</th>
                    <th>Status</th>
                    <th>Matched index</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $indexes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index['table']); ?></td>
                        <td><?php echo e($index['columns']); ?></td>
                        <td>
                            <?php if($index['status'] === 'ok'): ?>
                                <span class="badge bg-success">OK</span>
                            <?php elseif($index['status'] === 'missing_table'): ?>
                                <span class="badge bg-secondary">Missing table</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Missing</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted"><?php echo e($index['matched_index'] ?: 'No matching index found'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\index-health.blade.php ENDPATH**/ ?>
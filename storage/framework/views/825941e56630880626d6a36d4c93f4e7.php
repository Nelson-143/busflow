<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.system-health.partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Failed Jobs</h3>
    </div>
    <?php if (! ($hasTable)): ?>
        <div class="card-body"><div class="alert alert-warning mb-0">The failed_jobs table does not exist yet.</div></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th>Job</th>
                        <th>Queue</th>
                        <th>Error</th>
                        <th>Failed at</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $payload = json_decode($job->payload, true);
                            $displayName = $payload['displayName'] ?? $payload['job'] ?? 'Queued job';
                        ?>
                        <tr>
                            <td><div class="fw-bold"><?php echo e(class_basename($displayName)); ?></div><div class="text-muted small"><?php echo e($job->uuid); ?></div></td>
                            <td><?php echo e($job->connection); ?><div class="text-muted small"><?php echo e($job->queue); ?></div></td>
                            <td class="text-truncate" style="max-width: 420px;"><?php echo e(Str::limit($job->exception, 180)); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($job->failed_at)->format('M d, Y H:i')); ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="<?php echo e(route('admin.system-health.failed-jobs.retry', $job->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-sm btn-primary">Retry</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('admin.system-health.failed-jobs.delete', $job->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this failed job?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No failed jobs. Good breathing room.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(method_exists($jobs, 'links')): ?>
            <div class="card-footer"><?php echo e($jobs->links()); ?></div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\failed-jobs.blade.php ENDPATH**/ ?>
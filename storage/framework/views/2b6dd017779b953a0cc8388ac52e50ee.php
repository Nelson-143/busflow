<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.system-health.partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="row">
    <?php $__currentLoopData = [
        ['label' => 'Redis', 'value' => $summary['redis_connected'] ? 'Connected' : 'Offline', 'tone' => $summary['redis_connected'] ? 'success' : 'danger'],
        ['label' => 'Queue driver', 'value' => $summary['queue_connection'], 'tone' => $summary['queue_connection'] === 'sync' ? 'warning' : 'success'],
        ['label' => 'Queued jobs', 'value' => number_format($summary['queue_backlog']), 'tone' => $summary['queue_backlog'] > 100 ? 'warning' : 'primary'],
        ['label' => 'Failed jobs', 'value' => number_format($summary['failed_jobs']), 'tone' => $summary['failed_jobs'] ? 'danger' : 'success'],
        ['label' => 'Database size', 'value' => $summary['database_size'], 'tone' => 'primary'],
        ['label' => 'Old records', 'value' => number_format($summary['old_records']), 'tone' => $summary['old_records'] ? 'warning' : 'success'],
        ['label' => 'Missing indexes', 'value' => number_format($summary['missing_indexes']), 'tone' => $summary['missing_indexes'] ? 'warning' : 'success'],
        ['label' => 'Horizon', 'value' => $summary['horizon_installed'] ? 'Installed' : 'Not installed', 'tone' => $summary['horizon_installed'] ? 'success' : 'secondary'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="text-muted text-uppercase small"><?php echo e($card['label']); ?></div>
                    <div class="h3 mb-0 text-<?php echo e($card['tone']); ?>"><?php echo e($card['value']); ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Scaling Services</h3></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted small">Cache driver</div><div class="fw-bold"><?php echo e($summary['cache_driver']); ?></div></div>
                    <div class="col-md-6"><div class="text-muted small">Session driver</div><div class="fw-bold"><?php echo e($summary['session_driver']); ?></div></div>
                    <div class="col-md-6"><div class="text-muted small">Queue monitor</div><a href="<?php echo e($summary['horizon_route']); ?>" target="_blank" rel="noopener">Open Horizon</a></div>
                    <div class="col-md-6"><div class="text-muted small">Recommended queue</div><div class="fw-bold">redis</div></div>
                </div>
                <?php if (! ($summary['horizon_installed'])): ?>
                    <div class="alert alert-warning mt-3 mb-0">Laravel Horizon is not installed yet. The menu link is ready, but queue monitoring becomes active after Horizon is installed and configured.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Immediate Attention</h3></div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="<?php echo e(backpack_url('system-health/failed-jobs')); ?>">
                    <span>Failed jobs</span><span class="badge bg-<?php echo e($summary['failed_jobs'] ? 'danger' : 'success'); ?>"><?php echo e(number_format($summary['failed_jobs'])); ?></span>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="<?php echo e(backpack_url('system-health/cleanup')); ?>">
                    <span>Records pending cleanup</span><span class="badge bg-<?php echo e($summary['old_records'] ? 'warning' : 'success'); ?>"><?php echo e(number_format($summary['old_records'])); ?></span>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="<?php echo e(backpack_url('system-health/index-health')); ?>">
                    <span>Missing expected indexes</span><span class="badge bg-<?php echo e($summary['missing_indexes'] ? 'warning' : 'success'); ?>"><?php echo e(number_format($summary['missing_indexes'])); ?></span>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\overview.blade.php ENDPATH**/ ?>
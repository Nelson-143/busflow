<div class="card mb-3">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm <?php echo e(request()->is(config('backpack.base.route_prefix').'/system-health') ? 'btn-primary' : ''); ?>" href="<?php echo e(backpack_url('system-health')); ?>">Overview</a>
            <a class="btn btn-sm <?php echo e(request()->is(config('backpack.base.route_prefix').'/system-health/redis') ? 'btn-primary' : ''); ?>" href="<?php echo e(backpack_url('system-health/redis')); ?>">Redis Monitor</a>
            <a class="btn btn-sm" href="<?php echo e(url('/horizon')); ?>" target="_blank" rel="noopener">Queue Monitor</a>
            <a class="btn btn-sm <?php echo e(request()->is(config('backpack.base.route_prefix').'/system-health/failed-jobs') ? 'btn-primary' : ''); ?>" href="<?php echo e(backpack_url('system-health/failed-jobs')); ?>">Failed Jobs</a>
            <a class="btn btn-sm <?php echo e(request()->is(config('backpack.base.route_prefix').'/system-health/cleanup') ? 'btn-primary' : ''); ?>" href="<?php echo e(backpack_url('system-health/cleanup')); ?>">Cleanup Policies</a>
            <a class="btn btn-sm <?php echo e(request()->is(config('backpack.base.route_prefix').'/system-health/index-health') ? 'btn-primary' : ''); ?>" href="<?php echo e(backpack_url('system-health/index-health')); ?>">DB Index Health</a>
        </div>
    </div>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\partials\nav.blade.php ENDPATH**/ ?>
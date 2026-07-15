<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.system-health.partials.nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="card">
    <div class="card-header"><h3 class="card-title">Redis Monitor</h3></div>
    <div class="card-body">
        <?php if($redis['connected']): ?>
            <div class="alert alert-success">Redis is connected and responding with <?php echo e($redis['ping']); ?>.</div>
        <?php else: ?>
            <div class="alert alert-danger">Redis is not reachable. <?php echo e($redis['error']); ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-md-3"><div class="text-muted small">Memory used</div><div class="h4"><?php echo e($redis['memory_used']); ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Connected clients</div><div class="h4"><?php echo e($redis['connected_clients']); ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Cache hits</div><div class="h4"><?php echo e(number_format((int) $redis['cache_hits'])); ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Cache misses</div><div class="h4"><?php echo e(number_format((int) $redis['cache_misses'])); ?></div></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(backpack_view('blank'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\admin\system-health\redis.blade.php ENDPATH**/ ?>
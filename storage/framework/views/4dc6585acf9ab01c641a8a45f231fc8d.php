<header class="d-print-none <?php echo e(backpack_theme_config('classes.topHeader') ?? 'd-none d-lg-block px-3 navbar navbar-expand-md topbar-transparent'); ?>">
    <div class="<?php echo e(backpack_theme_config('options.useFluidContainers') ? 'container-fluid' : 'container-xl'); ?> d-flex justify-content-end">
        <div class="navbar-nav">
            <?php echo $__env->make(backpack_view('inc.menu'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</header><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\theme-tabler\resources\views\layouts\_vertical_transparent\header_container.blade.php ENDPATH**/ ?>
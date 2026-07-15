<header data-bs-theme=<?php echo e($theme ?? 'system'); ?> class="d-print-none <?php echo e(backpack_theme_config('classes.topHeader') ?? 'd-none d-lg-block px-3 navbar navbar-expand-md navbar-'.($theme ?? 'light')); ?>">
    <div class="<?php echo e(backpack_theme_config('options.useFluidContainers') ? 'container-fluid' : 'container-xl'); ?>">
        <div class="<?php echo e(backpack_theme_config('options.useFluidContainers') ? 'container-fluid' : 'container-xl'); ?> d-flex align-items-center justify-content-between">
            <a class="h2 text-decoration-none mb-0" href="<?php echo e(url(backpack_theme_config('home_link'))); ?>" title="<?php echo e(backpack_theme_config('project_name')); ?>">
                <?php echo backpack_theme_config('project_logo'); ?>

            </a>
            <div class="navbar-nav">
                <?php echo $__env->make(backpack_view('inc.menu'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
</header><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\theme-tabler\resources\views\layouts\_horizontal\header_container.blade.php ENDPATH**/ ?>
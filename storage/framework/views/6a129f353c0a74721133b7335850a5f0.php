<?php
    // defaults; backwards compatibility with Backpack 4.0 widgets
    $widget['wrapper']['class'] = $widget['wrapper']['class'] ?? $widget['wrapperClass'] ?? 'col-sm-6 col-lg-3';
    $accentColor = $widget['accentColor'] ?? 'primary';
?>

<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_start'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
<div class="<?php echo e($widget['class'] ?? 'card'); ?> <?php if($widget['ribbon'] ?? false): ?> border-start-0 <?php endif; ?>">

    <?php if($widget['ribbon'] ?? false): ?>
        <div class="ribbon ribbon-<?php echo e($widget['ribbon'][0] ?? 'top'); ?> bg-<?php echo e($accentColor); ?> <?php if(($widget['ribbon'][0] ?? '') === 'bottom'): ?> mb-3 <?php endif; ?>">
            <i class="la <?php echo e($widget['ribbon'][1] ?? ''); ?> fs-3"></i>
        </div>
    <?php endif; ?>

    <?php if($widget['statusBorder'] ?? false): ?>
        <div class="card-status-<?php echo e($widget['statusBorder']); ?> bg-<?php echo e($accentColor); ?>"></div>
    <?php endif; ?>

    <div class="card-body">
        <?php if(isset($widget['description'])): ?>
            <div class="subheader <?php if(($widget['ribbon'][0] ?? '') === 'bottom'): ?> pe-3 <?php endif; ?>"><?php echo $widget['description']; ?></div>
        <?php endif; ?>

        <?php if(isset($widget['value'])): ?>
            <div class="h1 mb-3 <?php if(($widget['ribbon'][0] ?? '') === 'bottom'): ?> pe-3 <?php endif; ?>"><?php echo $widget['value']; ?></div>
        <?php endif; ?>

        <?php if(isset($widget['hint'])): ?>
            <div class="d-flex mb-2">
                <div class="card-text <?php if(($widget['ribbon'][0] ?? '') === 'bottom'): ?> pe-3 <?php endif; ?>"><?php echo $widget['hint']; ?></div>
            </div>
        <?php endif; ?>

        <?php if(isset($widget['progress'])): ?>
            <div class="progress progress-sm">
                <div class="<?php echo e($widget['progressClass'] ?? 'progress-bar'); ?> bg-<?php echo e($accentColor); ?>" style="width: <?php echo e($widget['progress']); ?>%" role="progressbar" aria-valuenow="<?php echo e($widget['progress']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo e($widget['progress']); ?>% Complete">
                    <span class="visually-hidden"><?php echo e($widget['progress']); ?>% Complete</span>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <?php if(isset($widget['footer_link'])): ?>
        <div class="card-footer px-3 py-2">
            <a class="btn-block card-text d-flex justify-content-between align-items-center" href="<?php echo e($widget['footer_link'] ?? '#'); ?>"><span class="small font-weight-bold"><?php echo e($widget['footer_text'] ?? 'View more'); ?></span><i class="la la-angle-right"></i></a>
        </div>
    <?php endif; ?>
  </div>
<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_end'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\theme-tabler\resources\views\widgets\progress.blade.php ENDPATH**/ ?>
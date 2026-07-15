<?php
    // defaults; backwards compatibility with Backpack 4.0 widgets
    $widget['wrapper']['class'] = $widget['wrapper']['class'] ?? $widget['wrapperClass'] ?? 'col-sm-6 col-lg-3';
?>

<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_start'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<div class="<?php echo e($widget['class'] ?? 'card'); ?>" <?php $__currentLoopData = $widget['attributes'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($key); ?>="<?php echo e($value); ?>" <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>>
    <?php if(isset($widget['key'])): ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split($widget['content'], $widget['parameters'] ?? []);

$__html = app('livewire')->mount($__name, $__params, $widget['key'], $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php else: ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split($widget['content'], $widget['parameters'] ?? []);

$__html = app('livewire')->mount($__name, $__params, 'lw-1820510449-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php endif; ?>
</div>

<?php echo $__env->renderWhen(!empty($widget['wrapper']), backpack_view('widgets.inc.wrapper_end'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>

<?php if($widget['livewireAssets'] ?? false): ?>
    <?php if (! $__env->hasRenderedOnce('87712ca4-e95e-4370-b454-3ec1155fcfdd')): $__env->markAsRenderedOnce('87712ca4-e95e-4370-b454-3ec1155fcfdd');
$__env->startPush('after_styles'); ?>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php $__env->stopPush(); endif; ?>

    <?php if (! $__env->hasRenderedOnce('e15ea3d0-d2a4-4ae9-8113-76a98f7f917d')): $__env->markAsRenderedOnce('e15ea3d0-d2a4-4ae9-8113-76a98f7f917d');
$__env->startPush('after_scripts'); ?>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php $__env->stopPush(); endif; ?>
<?php endif; ?>

<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\backpack\ui\widgets\livewire.blade.php ENDPATH**/ ?>
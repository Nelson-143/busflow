<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'color',
    'dot',
    'animated',
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'color',
    'dot',
    'animated',
]); ?>
<?php foreach (array_filter(([
    'color',
    'dot',
    'animated',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<span <?php echo e($attributes->class(['status status-'.$color])); ?>>

    <?php if(isset($dot)): ?>
    <span class="status-dot <?php if(isset($animated)): ?> status-dot-animated <?php endif; ?>"></span>
    <?php endif; ?>

    <?php echo e($slot); ?>

</span>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\components\status\index.blade.php ENDPATH**/ ?>
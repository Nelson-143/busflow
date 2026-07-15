<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([

]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([

]); ?>
<?php foreach (array_filter(([

]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<th scope="col" <?php echo e($attributes->class(['align-middle text-center'])); ?>>
    <?php echo e($slot); ?>

</th>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\components\table\th.blade.php ENDPATH**/ ?>
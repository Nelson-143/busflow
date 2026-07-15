<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['columnTitle' => '', 'customLabelAttributes' => ['default' => true]]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['columnTitle' => '', 'customLabelAttributes' => ['default' => true]]); ?>
<?php foreach (array_filter((['columnTitle' => '', 'customLabelAttributes' => ['default' => true]]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<span <?php echo e($customLabelAttributes->except(['default', 'default-colors', 'default-styling'])); ?>>
    <?php echo e($columnTitle); ?>

</span>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\table\th\label.blade.php ENDPATH**/ ?>
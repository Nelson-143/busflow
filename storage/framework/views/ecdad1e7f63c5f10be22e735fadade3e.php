<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['searchIcon','searchIconClasses','searchIconOtherAttributes']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['searchIcon','searchIconClasses','searchIconOtherAttributes']); ?>
<?php foreach (array_filter((['searchIcon','searchIconClasses','searchIconOtherAttributes']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<div class="relative inset-y-0 left-6
            inline-flex items-center 
            pointer-events-none">

        <?php echo e(svg($searchIcon, $searchIconClasses, $searchIconOtherAttributes)); ?>

</div>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\tools\toolbar\items\search\icon.blade.php ENDPATH**/ ?>
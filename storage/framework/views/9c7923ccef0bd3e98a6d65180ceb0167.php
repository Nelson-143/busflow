<?php foreach ((['isTailwind','isBootstrap']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['customAttributes' => [], 'displayMinimisedOnReorder' => true]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['customAttributes' => [], 'displayMinimisedOnReorder' => true]); ?>
<?php foreach (array_filter((['customAttributes' => [], 'displayMinimisedOnReorder' => true]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php if($isTailwind): ?>
    <tr <?php echo e($attributes
            ->merge($customAttributes)
            ->class([
                'laravel-livewire-tables-reorderingMinimised',
                'bg-white dark:bg-gray-700 dark:text-white' => ($customAttributes['default'] ?? true),
            ])
            ->except(['default','default-styling','default-colors'])); ?>

    >
        <?php echo e($slot); ?>

    </tr>
<?php elseif($isBootstrap): ?>
    <tr <?php echo e($attributes
            ->merge($customAttributes)
            ->class([
                'laravel-livewire-tables-reorderingMinimised',
                '' => $customAttributes['default'] ?? true,
            ])
            ->except(['default','default-styling','default-colors'])); ?>

    >
        <?php echo e($slot); ?>

    </tr>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\table\tr\plain.blade.php ENDPATH**/ ?>
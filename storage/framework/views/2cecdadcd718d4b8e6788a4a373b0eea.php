<?php foreach (([ 'rowIndex', 'rowID','isTailwind','isBootstrap']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['column' => null, 'customAttributes' => [], 'displayMinimisedOnReorder' => false, 'hideUntilReorder' => false]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['column' => null, 'customAttributes' => [], 'displayMinimisedOnReorder' => false, 'hideUntilReorder' => false]); ?>
<?php foreach (array_filter((['column' => null, 'customAttributes' => [], 'displayMinimisedOnReorder' => false, 'hideUntilReorder' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>


<?php if($isTailwind): ?>
    <td x-cloak <?php echo e($attributes
        ->merge($customAttributes)
        ->class([
            'px-6 py-4 whitespace-nowrap text-sm font-medium dark:text-white' => $customAttributes['default'] ?? true,
            'hidden' => $column && $column->shouldCollapseAlways(),
            'hidden md:table-cell' => $column && $column->shouldCollapseOnMobile(),
            'hidden lg:table-cell' => $column && $column->shouldCollapseOnTablet(),
        ])
        ->except(['default','default-styling','default-colors'])); ?> <?php if($hideUntilReorder): ?> x-show="reorderDisplayColumn" <?php endif; ?> >
        <?php echo e($slot); ?>

    </td>
<?php elseif($isBootstrap): ?>
    <td <?php echo e($attributes
        ->merge($customAttributes)
        ->class([
            '' => $customAttributes['default'] ?? true,
            'd-none' => $column && $column->shouldCollapseAlways(),
            'd-none d-md-table-cell' => $column && $column->shouldCollapseOnMobile(),
            'd-none d-lg-table-cell' => $column && $column->shouldCollapseOnTablet(),
        ])
        ->except(['default','default-styling','default-colors'])); ?>>
        <?php echo e($slot); ?>

    </td>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\table\td\plain.blade.php ENDPATH**/ ?>
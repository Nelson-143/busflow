<?php foreach ((['component', 'row', 'rowIndex', 'tableName', 'primaryKey','isTailwind','isBootstrap']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['column', 'colIndex']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['column', 'colIndex']); ?>
<?php foreach (array_filter((['column', 'colIndex']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $customAttributes = $this->getTdAttributes($column, $row, $colIndex, $rowIndex)
?>

<td wire:key="<?php echo e($tableName . '-table-td-'.$row->{$primaryKey}.'-'.$column->getSlug()); ?>"
    <?php if($column->isClickable()): ?>
        <?php if($this->getTableRowUrlTarget($row) === "navigate"): ?> wire:navigate href="<?php echo e($this->getTableRowUrl($row)); ?>"
        <?php else: ?> onclick="window.open('<?php echo e($this->getTableRowUrl($row)); ?>', '<?php echo e($this->getTableRowUrlTarget($row) ?? '_self'); ?>')"
        <?php endif; ?>
    <?php endif; ?>
        <?php echo e($attributes->merge($customAttributes)
                ->class(['px-6 py-4 whitespace-nowrap text-sm font-medium dark:text-white' => $isTailwind && ($customAttributes['default'] ?? true)])
                ->class(['hidden' =>  $isTailwind && $column && $column->shouldCollapseAlways()])
                ->class(['hidden md:table-cell' => $isTailwind && $column && $column->shouldCollapseOnMobile()])
                ->class(['hidden lg:table-cell' => $isTailwind && $column && $column->shouldCollapseOnTablet()])
                ->class(['' => $isBootstrap && ($customAttributes['default'] ?? true)])
                ->class(['d-none' => $isBootstrap && $column && $column->shouldCollapseAlways()])
                ->class(['d-none d-md-table-cell' => $isBootstrap && $column && $column->shouldCollapseOnMobile()])
                ->class(['d-none d-lg-table-cell' => $isBootstrap && $column && $column->shouldCollapseOnTablet()])
                ->class(['laravel-livewire-tables-cursor' => $isBootstrap && $column && $column->isClickable()])
                ->except('default')); ?>

    >
        <?php echo e($slot); ?>

</td>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-tables\components\table\td.blade.php ENDPATH**/ ?>
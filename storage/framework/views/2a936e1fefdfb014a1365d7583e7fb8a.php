<?php foreach ((['isTailwind','isBootstrap']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['column', 'index']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['column', 'index']); ?>
<?php foreach (array_filter((['column', 'index']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $allThAttributes = $this->getAllThAttributes($column);
    $customThAttributes = $allThAttributes['customAttributes'];
    $customSortButtonAttributes = $allThAttributes['sortButtonAttributes'];
    $customLabelAttributes = $allThAttributes['labelAttributes'];
    $customIconAttributes = $this->getThSortIconAttributes($column);
    $direction = $column->hasField() ? $this->getSort($column->getColumnSelectName()) : $this->getSort($column->getSlug()) ?? null;
?>

<th <?php echo e($attributes->merge($customThAttributes)
        ->class([
            'text-gray-500 dark:bg-gray-800 dark:text-gray-400' => $isTailwind && (($customThAttributes['default-colors'] ?? true) || ($customThAttributes['default'] ?? true)),
            'px-6 py-3 text-left text-xs font-medium whitespace-nowrap uppercase tracking-wider' => $isTailwind && (($customThAttributes['default-styling'] ?? true) || ($customThAttributes['default'] ?? true)),
            'hidden' => $isTailwind && $column->shouldCollapseAlways(),
            'hidden md:table-cell' => $isTailwind && $column->shouldCollapseOnMobile(),
            'hidden lg:table-cell' => $isTailwind && $column->shouldCollapseOnTablet(),
            '' => $isBootstrap && ($customThAttributes['default'] ?? true),
            'd-none' => $isBootstrap && $column->shouldCollapseAlways(),
            'd-none d-md-table-cell' => $isBootstrap && $column->shouldCollapseOnMobile(),
            'd-none d-lg-table-cell' => $isBootstrap && $column->shouldCollapseOnTablet(),
        ])
        ->except(['default', 'default-colors', 'default-styling'])); ?>>
    <?php if($column->getColumnLabelStatus()): ?>
        <?php if (! ($this->sortingIsEnabled() && ($column->isSortable() || $column->getSortCallback()))): ?>
            <?php if (isset($component)) { $__componentOriginald597ece0827f81da049a25674ee34d0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald597ece0827f81da049a25674ee34d0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.table.th.label','data' => ['customLabelAttributes' => $customLabelAttributes,'columnTitle' => $column->getTitle()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::table.th.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['customLabelAttributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customLabelAttributes),'columnTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($column->getTitle())]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $attributes = $__attributesOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__attributesOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $component = $__componentOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__componentOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
        <?php else: ?>
            <?php if($isTailwind): ?>

                <button wire:click="sortBy('<?php echo e($column->getColumnSortKey()); ?>')" <?php echo e($attributes->merge($customSortButtonAttributes)
                            ->class([
                                'text-gray-500 dark:text-gray-400' => (($customSortButtonAttributes['default-colors'] ?? true) || ($customSortButtonAttributes['default'] ?? true)),
                                'flex items-center space-x-1 text-left text-xs leading-4 font-medium uppercase tracking-wider group focus:outline-none' => (($customSortButtonAttributes['default-styling'] ?? true) || ($customSortButtonAttributes['default'] ?? true)),
                            ])
                            ->except(['default', 'default-colors', 'default-styling', 'wire:key'])); ?>>
                    <?php if (isset($component)) { $__componentOriginald597ece0827f81da049a25674ee34d0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald597ece0827f81da049a25674ee34d0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.table.th.label','data' => ['customLabelAttributes' => $customLabelAttributes,'columnTitle' => $column->getTitle()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::table.th.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['customLabelAttributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customLabelAttributes),'columnTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($column->getTitle())]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $attributes = $__attributesOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__attributesOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $component = $__componentOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__componentOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginald04625f556cffd8002726af5c6e9144f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald04625f556cffd8002726af5c6e9144f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.table.th.sort-icons','data' => ['direction' => $direction,'customIconAttributes' => $customIconAttributes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::table.th.sort-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'customIconAttributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customIconAttributes)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald04625f556cffd8002726af5c6e9144f)): ?>
<?php $attributes = $__attributesOriginald04625f556cffd8002726af5c6e9144f; ?>
<?php unset($__attributesOriginald04625f556cffd8002726af5c6e9144f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald04625f556cffd8002726af5c6e9144f)): ?>
<?php $component = $__componentOriginald04625f556cffd8002726af5c6e9144f; ?>
<?php unset($__componentOriginald04625f556cffd8002726af5c6e9144f); ?>
<?php endif; ?>
                </button>
            <?php elseif($isBootstrap): ?>
                <div wire:click="sortBy('<?php echo e($column->getColumnSortKey()); ?>')" <?php echo e($attributes->merge($customSortButtonAttributes)
                            ->class([
                                'd-flex align-items-center laravel-livewire-tables-cursor' => (($customSortButtonAttributes['default-styling'] ?? true) || ($customSortButtonAttributes['default'] ?? true))
                            ])
                            ->except(['default', 'default-colors', 'default-styling', 'wire:key'])); ?>>
                    <?php if (isset($component)) { $__componentOriginald597ece0827f81da049a25674ee34d0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald597ece0827f81da049a25674ee34d0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.table.th.label','data' => ['customLabelAttributes' => $customLabelAttributes,'columnTitle' => $column->getTitle()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::table.th.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['customLabelAttributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customLabelAttributes),'columnTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($column->getTitle())]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $attributes = $__attributesOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__attributesOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald597ece0827f81da049a25674ee34d0b)): ?>
<?php $component = $__componentOriginald597ece0827f81da049a25674ee34d0b; ?>
<?php unset($__componentOriginald597ece0827f81da049a25674ee34d0b); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginald04625f556cffd8002726af5c6e9144f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald04625f556cffd8002726af5c6e9144f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.table.th.sort-icons','data' => ['direction' => $direction,'customIconAttributes' => $customIconAttributes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::table.th.sort-icons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'customIconAttributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customIconAttributes)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald04625f556cffd8002726af5c6e9144f)): ?>
<?php $attributes = $__attributesOriginald04625f556cffd8002726af5c6e9144f; ?>
<?php unset($__attributesOriginald04625f556cffd8002726af5c6e9144f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald04625f556cffd8002726af5c6e9144f)): ?>
<?php $component = $__componentOriginald04625f556cffd8002726af5c6e9144f; ?>
<?php unset($__componentOriginald04625f556cffd8002726af5c6e9144f); ?>
<?php endif; ?>

                </div>
            <?php endif; ?>

        <?php endif; ?>
    <?php endif; ?>
</th>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\table\th.blade.php ENDPATH**/ ?>
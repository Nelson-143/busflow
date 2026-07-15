<?php foreach (([ 'tableName','isTailwind','isBootstrap','isBootstrap4','isBootstrap5', 'localisationPath']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>

<div <?php echo e($attributes->merge([

    'wire:loading.class' => $this->displayFilterPillsWhileLoading ? '' : 'invisible',
    'x-cloak',
])
->class([
    'mb-4 px-4 md:p-0' => $isTailwind,
    'mb-3' => $isBootstrap,
])); ?>>
    <small class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'text-gray-700 dark:text-white' => $isTailwind,
        '' =>  $isBootstrap,
    ]); ?>">
        <?php echo e(__($localisationPath.'Applied Filters')); ?>:
    </small>
    <?php foreach ($this->getPillDataForFilter() as $filterKey => $filterPillData): ?>

        <?php if($filterPillData->hasCustomPillBlade): ?>
            <?php echo $__env->make($filterPillData->getCustomPillBlade(), ['filter' => $this->getFilterByKey($filterKey), 'filterPillData' => $filterPillData], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal2cce0fdf82a4bdfcb439a47d14fea645 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2cce0fdf82a4bdfcb439a47d14fea645 = $attributes; } ?>
<?php $component = Rappasoft\LaravelLivewireTables\View\Components\FilterPill::resolve(['filterKey' => $filterKey,'filterPillData' => $filterPillData] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::filter-pill'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Rappasoft\LaravelLivewireTables\View\Components\FilterPill::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2cce0fdf82a4bdfcb439a47d14fea645)): ?>
<?php $attributes = $__attributesOriginal2cce0fdf82a4bdfcb439a47d14fea645; ?>
<?php unset($__attributesOriginal2cce0fdf82a4bdfcb439a47d14fea645); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2cce0fdf82a4bdfcb439a47d14fea645)): ?>
<?php $component = $__componentOriginal2cce0fdf82a4bdfcb439a47d14fea645; ?>
<?php unset($__componentOriginal2cce0fdf82a4bdfcb439a47d14fea645); ?>
<?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (isset($component)) { $__componentOriginalf2ac2127214bfbd55fce482c4884d1da = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2ac2127214bfbd55fce482c4884d1da = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'livewire-tables::components.tools.filter-pills.buttons.reset-all','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('livewire-tables::tools.filter-pills.buttons.reset-all'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf2ac2127214bfbd55fce482c4884d1da)): ?>
<?php $attributes = $__attributesOriginalf2ac2127214bfbd55fce482c4884d1da; ?>
<?php unset($__attributesOriginalf2ac2127214bfbd55fce482c4884d1da); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf2ac2127214bfbd55fce482c4884d1da)): ?>
<?php $component = $__componentOriginalf2ac2127214bfbd55fce482c4884d1da; ?>
<?php unset($__componentOriginalf2ac2127214bfbd55fce482c4884d1da); ?>
<?php endif; ?>
</div><?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\tools\filter-pills.blade.php ENDPATH**/ ?>
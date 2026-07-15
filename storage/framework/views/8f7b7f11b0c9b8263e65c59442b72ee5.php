<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['component', 'tableName', 'primaryKey', 'isTailwind', 'isBootstrap','isBootstrap4', 'isBootstrap5']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['component', 'tableName', 'primaryKey', 'isTailwind', 'isBootstrap','isBootstrap4', 'isBootstrap5']); ?>
<?php foreach (array_filter((['component', 'tableName', 'primaryKey', 'isTailwind', 'isBootstrap','isBootstrap4', 'isBootstrap5']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<div wire:key="<?php echo e($tableName); ?>-wrapper" >
    <div <?php echo e($attributes->merge($this->getComponentWrapperAttributes())); ?>

        <?php if($this->hasRefresh()): ?> wire:poll<?php echo e($this->getRefreshOptions()); ?> <?php endif; ?>
        <?php if($this->isFilterLayoutSlideDown()): ?> wire:ignore.self <?php endif; ?>>

        <div>
        <?php if($this->debugIsEnabled()): ?>
            <?php echo $__env->make('livewire-tables::includes.debug', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php if($this->offlineIndicatorIsEnabled()): ?>
            <?php echo $__env->make('livewire-tables::includes.offline', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\rstoresV1R\busflow\vendor\rappasoft\laravel-livewire-tables\resources\views\components\wrapper.blade.php ENDPATH**/ ?>
<?php foreach ((['isTailwind', 'isBootstrap', 'tableName', 'component']) as $__key => $__value) {
    $__consumeVariable = is_string($__key) ? $__key : $__value;
    $$__consumeVariable = is_string($__key) ? $__env->getConsumableComponentData($__key, $__value) : $__env->getConsumableComponentData($__value);
} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['colCount' => 1]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['colCount' => 1]); ?>
<?php foreach (array_filter((['colCount' => 1]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
$customAttributes['loader-wrapper'] = $this->getLoadingPlaceHolderWrapperAttributes();
$customAttributes['loader-icon'] = $this->getLoadingPlaceHolderIconAttributes();
?>
<?php if($this->hasLoadingPlaceholderBlade()): ?>
    <?php echo $__env->make($this->getLoadingPlaceHolderBlade(), ['colCount' => $colCount], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php else: ?>

    <tr wire:key="<?php echo e($tableName); ?>-loader" class="hidden d-none"
    <?php echo e($attributes->merge($customAttributes['loader-wrapper'])
            ->class(['w-full text-center h-screen place-items-center align-middle' => $isTailwind && ($customAttributes['loader-wrapper']['default'] ?? true)])
            ->class(['w-100 text-center h-100 align-items-center' => $isBootstrap && ($customAttributes['loader-wrapper']['default'] ?? true)])); ?>

    wire:loading.class.remove="hidden d-none"
    >
        <td colspan="<?php echo e($colCount); ?>">
            <div class="h-min self-center align-middle text-center">
                <div class="lds-hourglass"
                <?php echo e($attributes->merge($customAttributes['loader-icon'])
                            ->class(['lds-hourglass' => $isTailwind && ($customAttributes['loader-icon']['default'] ?? true)])
                            ->class(['lds-hourglass' => $isBootstrap && ($customAttributes['loader-icon']['default'] ?? true)])
                            ->except('default')); ?>

                ></div>
                <div><?php echo e($this->getLoadingPlaceholderContent()); ?></div>
            </div>
        </td>
    </tr>

<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-tables\components\includes\loading.blade.php ENDPATH**/ ?>
<div>
    <?php if (isset($component)) { $__componentOriginalfdd01c2cbd236952fb3ecf058fa78a0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdd01c2cbd236952fb3ecf058fa78a0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.virtual-select','data' => ['id' => 'supplier_id','wire:model' => 'selectedSupplier','options' => 'suppliers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('virtual-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'supplier_id','wire:model' => 'selectedSupplier','options' => 'suppliers']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfdd01c2cbd236952fb3ecf058fa78a0f)): ?>
<?php $attributes = $__attributesOriginalfdd01c2cbd236952fb3ecf058fa78a0f; ?>
<?php unset($__attributesOriginalfdd01c2cbd236952fb3ecf058fa78a0f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfdd01c2cbd236952fb3ecf058fa78a0f)): ?>
<?php $component = $__componentOriginalfdd01c2cbd236952fb3ecf058fa78a0f; ?>
<?php unset($__componentOriginalfdd01c2cbd236952fb3ecf058fa78a0f); ?>
<?php endif; ?>

    
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\supplier-dropdown.blade.php ENDPATH**/ ?>
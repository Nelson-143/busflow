<div
    x-data="{
        options: <?php if ((object) ($attributes['options']) instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes['options']->value()); ?>')<?php echo e($attributes['options']->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes['options']); ?>')<?php endif; ?>,
        selectValue: <?php if ((object) ($attributes->whereStartsWith('wire:model')->first()) instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes->whereStartsWith('wire:model')->first()->value()); ?>')<?php echo e($attributes->whereStartsWith('wire:model')->first()->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes->whereStartsWith('wire:model')->first()); ?>')<?php endif; ?>
    }"
    x-init="
        VirtualSelect.init({
            ele: $refs.select,
            options: options,
            search: true,
            placeholder: 'Select',
            noOptionsText: 'No results found',
            maxWidth: '100%'
        })

        $nextTick(() => { $refs.select.setValue(selectValue) })

        $refs.select.addEventListener('change', () =>
        {
            if ([null, undefined, ''].includes($refs.select.value))
            {
                return
            }
            $wire.set('<?php echo e($attributes->whereStartsWith('wire:model')->first()); ?>', $refs.select.value)
        })

        $watch('options', () => $refs.select.setOptions(options))
        console.log(options)
    "
    x-ref="select" wire:ignore<?php echo e($attributes); ?>>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\components\virtual-select.blade.php ENDPATH**/ ?>
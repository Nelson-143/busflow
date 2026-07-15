<?php
    $rulesValues = $actionRulesClass->recoverFromAction($row, 'pg:radio');
    
    $inputAttributes = new \Illuminate\View\ComponentAttributeBag([
        'class' => $theme->radio->inputClass,
    ]);
    
    if (filled($rulesValues['setAttributes'])) {
        foreach ($rulesValues['setAttributes'] as $rulesAttributes) {
            $inputAttributes = $inputAttributes->merge([
                $rulesAttributes['attribute'] => $rulesAttributes['value'],
            ]);
        }
    }
?>
<?php if(filled($rulesValues['hide'])): ?>
    <td
        class="<?php echo e($theme->radio->thClass); ?>"
        style="<?php echo e($theme->radio->thStyle); ?>"
    >
    </td>
<?php elseif(filled($rulesValues['disable'])): ?>
    <td
        class="<?php echo e($theme->radio->thClass); ?>"
        style="<?php echo e($theme->radio->thStyle); ?>"
    >
        <div class="<?php echo e($theme->radio->divClass); ?>">
            <label class="<?php echo e($theme->radio->labelClass); ?>">
                <input
                    <?php echo e($inputAttributes); ?>

                    disabled
                    type="radio"
                >
            </label>
        </div>
    </td>
<?php else: ?>
    <td
        class="<?php echo e($theme->radio->thClass); ?>"
        style="<?php echo e($theme->radio->thStyle); ?>"
    >
        <div class="<?php echo e($theme->radio->divClass); ?>">
            <label class="<?php echo e($theme->radio->labelClass); ?>">
                <input
                    type="radio"
                    <?php echo e($inputAttributes); ?>

                    wire:model.live="selectedRow"
                    value="<?php echo e($attribute); ?>"
                >
            </label>
        </div>
    </td>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-powergrid\components\radio-row.blade.php ENDPATH**/ ?>

<?php
$value = old_empty_or_null($field['name'], '') ??  $field['value'] ?? $field['default'] ?? '';
?>


<?php echo $__env->make('crud::fields.inc.wrapper_start', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <label><?php echo $field['label']; ?></label>
    <?php echo $__env->make('crud::fields.inc.translatable_icon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="input-group">
        <?php if(isset($field['prefix'])): ?> <span class="input-group-text"><?php echo $field['prefix']; ?></span> <?php endif; ?>
        <input
            type="text"
            name="<?php echo e($field['name']); ?>"
            value="<?php echo e($value); ?>"
            pattern="#[0-9a-f]{6}"
            maxlength="7"
            data-init-function="bpFieldInitColorElement"
            <?php echo $__env->make('crud::fields.inc.attributes', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        />
        <span class="input-group-text">
            <input
                type="color"
                value="<?php echo e($value); ?>"
            />
        </span>
        <?php if(isset($field['suffix'])): ?> <span class="input-group-text"><?php echo $field['suffix']; ?></span> <?php endif; ?>
    </div>

    
    <?php if(isset($field['hint'])): ?>
        <p class="help-block"><?php echo $field['hint']; ?></p>
    <?php endif; ?>
<?php echo $__env->make('crud::fields.inc.wrapper_end', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


<?php $__env->startPush('crud_fields_styles'); ?>
    <?php $bassetBlock = 'backpack/crud/fields/color.css'; ob_start(); ?>
    <style>
        [bp-field-type="color"] input[type="color"] {
            background-color: unset;
            border: 0;
            width: 1.8rem;
            height: 1.8rem;
        }
        [bp-field-type="color"] .input-group-text {
            padding: 0 0.4rem;
        }
    </style>
    <?php Basset::bassetBlock($bassetBlock, ob_get_clean()); ?>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('crud_fields_scripts'); ?>
    <?php $bassetBlock = 'backpack/crud/fields/color.js'; ob_start(); ?>
    <script>
        function bpFieldInitColorElement(element) {
            let inputText = element[0];
            let inputColor = inputText.nextElementSibling.querySelector('input');

            inputText.addEventListener('input', () => inputText.value = inputColor.value = '#' + inputText.value.replace(/[^\da-f]/gi, '').toLowerCase());
            inputColor.addEventListener('input', () => inputText.value = inputColor.value);
        }
    </script>
    <?php Basset::bassetBlock($bassetBlock, ob_get_clean()); ?>
<?php $__env->stopPush(); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\fields\color.blade.php ENDPATH**/ ?>
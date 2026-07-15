<?php
    $column['value'] = $column['value'] ?? data_get($entry, $column['name']);
    $column['escaped'] = $column['escaped'] ?? true;
    $column['showColorHex'] = $column['showColorHex'] ?? true;

    if($column['value'] instanceof \Closure) {
        $column['value'] = $column['value']($entry);
    }
  
    $column['text'] = $column['value'] ?? $column['default'] ?? '-';
?>

<span>
    <?php echo $__env->renderWhen(!empty($column['wrapper']), 'crud::columns.inc.wrapper_start', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
        <?php if(!empty($column['value'])): ?>
            <?php if($column['escaped']): ?>
                <span title="<?php echo $column['text']; ?>" class="btn rounded-circle" style="font-size: 0.5rem; background-color: <?php echo $column['text']; ?>">&nbsp;</span>
                <?php if($column['showColorHex']): ?>
                <?php echo $column['text']; ?>

                <?php endif; ?>
            <?php else: ?>
                <span title="<?php echo e($column['text']); ?>" class="btn rounded-circle" style="font-size: 0.5rem; background-color: <?php echo e($column['text']); ?>">&nbsp;</span>
                <?php if($column['showColorHex']): ?>
                <?php echo e($column['text']); ?>

                <?php endif; ?>
            <?php endif; ?>
        <?php else: ?>
            <?php echo e($column['text']); ?>

        <?php endif; ?>
    <?php echo $__env->renderWhen(!empty($column['wrapper']), 'crud::columns.inc.wrapper_end', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
</span>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\columns\color.blade.php ENDPATH**/ ?>
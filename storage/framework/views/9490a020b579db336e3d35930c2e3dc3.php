<a href="<?php echo e($path); ?>" <?php echo count($attributes) ? $column->arrayToAttributes($attributes) : ''; ?>>
    <?php if($column->isHtml()): ?>
        <?php echo $title; ?>

    <?php else: ?>
        <?php echo e($title); ?>

    <?php endif; ?>
</a>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-tables\includes\columns\link.blade.php ENDPATH**/ ?>
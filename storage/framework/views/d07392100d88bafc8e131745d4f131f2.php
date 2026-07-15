<?php
    $column['format'] = $column['format'] ?? 'H:mm';
?>
<?php echo $__env->make('crud::columns.date', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\backpack\crud\columns\time.blade.php ENDPATH**/ ?>
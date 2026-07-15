<?php
    $column['format'] = $column['format'] ?? 'H:mm';
?>
<?php echo $__env->make('crud::columns.date', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\columns\time.blade.php ENDPATH**/ ?>
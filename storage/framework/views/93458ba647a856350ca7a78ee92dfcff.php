<?php
    $column['prefix'] = $column['prefix'] ?? 'Week ';
    $column['format'] = $column['format'] ?? 'W Y';

?>
<?php echo $__env->make('crud::columns.date', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\backpack\crud\columns\week.blade.php ENDPATH**/ ?>
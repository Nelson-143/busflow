<?php
    $column['value'] = $column['value'] ?? data_get($entry, $column['name']);
    $column['wrapper']['element'] = $column['wrapper']['element'] ?? $column['element'] ?? 'a';
    $column['wrapper']['target'] = $column['wrapper']['target'] ?? $column['target'] ?? '_blank';
    $column['wrapper']['href'] = $column['value'];
    $rel = $column['wrapper']['rel'] ?? $column['rel'] ?? null;

    if($rel !== false)  {
        $column['wrapper']['rel'] = $rel ?? 'noreferrer';
    }
?>
<?php echo $__env->make('crud::columns.text', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\vendor\backpack\crud\src\resources\views\crud\columns\url.blade.php ENDPATH**/ ?>
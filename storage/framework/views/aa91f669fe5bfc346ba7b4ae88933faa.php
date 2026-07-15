<template
    x-cloak
    x-if="detailState"
>
    <td colspan="999">
        <?php if(data_get($setUp, 'detail.state.' . $row->{$primaryKey})): ?>
            <?php
                $rulesValues = $actionRulesClass->recoverFromAction($row, 'pg:rows');
            ?>

            <?php if(filled($rulesValues['detailView'])): ?>
                <?php echo $__env->make($rulesValues['detailView'][0]['detailView'], [
                    'id' => data_get($row, $primaryKey),
                    'options' => array_merge(
                        data_get($setUp, 'detail.options'),
                        $rulesValues['detailView']['0']['options']),
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make(data_get($setUp, 'detail.view'), [
                    'id' => data_get($row, $primaryKey),
                    'options' => data_get($setUp, 'detail.options'),
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        <?php endif; ?>
    </td>
</template>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-powergrid\components\table\detail.blade.php ENDPATH**/ ?>
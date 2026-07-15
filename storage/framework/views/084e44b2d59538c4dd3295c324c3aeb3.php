<?php use \PowerComponents\LivewirePowerGrid\Components\Rules\RuleManager; ?>

<?php if(data_get($setUp, 'detail.state.' . $rowId)): ?>
    <?php
        $rulesValues = $actionRulesClass->recoverFromAction($row, RuleManager::TYPE_ROWS);
    ?>

    <td colspan="999">
        <?php if(filled($rulesValues['detailView'])): ?>
            <?php echo $__env->renderWhen(data_get($setUp, 'detail.state.' . $row->{$this->realPrimaryKey}),
                $rulesValues['detailView'][0]['detailView'],
                [
                    'id' => data_get($row, $this->realPrimaryKey),
                    'options' => array_merge(
                        data_get($setUp, 'detail.options'),
                        $rulesValues['detailView']['0']['options']),
                ]
            , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
        <?php else: ?>
            <?php echo $__env->renderWhen(data_get($setUp, 'detail.state.' . $row->{$this->realPrimaryKey}),
                data_get($setUp, 'detail.view'),
                [
                    'id' => data_get($row, $this->realPrimaryKey),
                    'options' => data_get($setUp, 'detail.options'),
                ]
            , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
        <?php endif; ?>
    </td>
<?php endif; ?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\power-components\livewire-powergrid\resources\views\components\table\detail.blade.php ENDPATH**/ ?>
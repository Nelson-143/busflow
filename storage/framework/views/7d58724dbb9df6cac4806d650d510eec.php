<th>
    <tr
        class="<?php echo e($theme->table->trBodyClass); ?>"
        style="<?php echo e($theme->table->trBodyStyle); ?>"
    >
        <td
            class="<?php echo e($theme->table->tdBodyEmptyClass); ?>"
            style="<?php echo e($theme->table->tdBodyEmptyStyle); ?>"
            colspan="<?php echo e(($checkbox ? 1 : 0) + count($columns) + (data_get($setUp, 'detail.showCollapseIcon') ? 1 : 0)); ?>"
        >
            <span><?php echo e(trans('livewire-powergrid::datatable.labels.no_data')); ?></span>
        </td>
    </tr>
</th>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-powergrid\components\table\th-empty.blade.php ENDPATH**/ ?>
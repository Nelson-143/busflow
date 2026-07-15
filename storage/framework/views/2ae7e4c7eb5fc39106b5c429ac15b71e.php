<div>
    <?php if($this->debugIsEnabled()): ?>
        <p><strong><?php echo app('translator')->get('Debugging Values'); ?>:</strong></p>

        <?php if(! app()->runningInConsole()): ?>
            <div class="mb-4"><?php dump((new \Rappasoft\LaravelLivewireTables\DataTransferObjects\DebuggableData($this))->toArray()); ?></div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php /**PATH C:\rstoresV1R\busflow\resources\views\vendor\livewire-tables\includes\debug.blade.php ENDPATH**/ ?>
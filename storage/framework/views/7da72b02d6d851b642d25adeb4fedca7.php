<div class="input-group d-flex justify-content-center shadow-none">
    <input wire:model="quantity.<?php echo e($cart_item->id); ?>" style="min-width: 40px;max-width: 90px;"
           type="number"
           class="form-control"
           min="1"
           value="<?php echo e($cart_item->qty); ?>"
    >

    <div class="input-group-append">
        <button type="button" wire:click="updateQuantity('<?php echo e($cart_item->rowId); ?>', <?php echo e($cart_item->id); ?>)" class="btn btn-icon btn-info">

            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
        </button>
    </div>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\includes\product-cart-quantity.blade.php ENDPATH**/ ?>
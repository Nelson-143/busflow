<div>
    <div>
        <?php if(session()->has('message')): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <div class="alert-body">
                    <span><?php echo e(session('message')); ?></span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-responsive position-relative">
            <div wire:loading.flex class="col-12 position-absolute justify-content-center align-items-center" style="top:0;right:0;left:0;bottom:0;background-color: rgba(255,255,255,0.5);z-index: 99;">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only"></span>
                </div>
            </div>
            <table class="table table-bordered">
                <thead class="thead-dark">
                <tr>
                    <th class="align-middle">Product</th>
                    <th class="align-middle text-center">Net Unit Price</th>
                    <th class="align-middle text-center">Stock</th>
                    <th class="align-middle text-center">Quantity</th>
                    <th class="align-middle text-center">Discount</th>
                    <th class="align-middle text-center">Tax</th>
                    <th class="align-middle text-center">Sub Total</th>
                    <th class="align-middle text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                    <?php if($cart_items->isNotEmpty()): ?>
                        <?php $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart_item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="align-middle">
                                    <?php echo e($cart_item->name); ?> <br>
                                    <span class="badge badge-success">
                                        <?php echo e($cart_item->options->code); ?>

                                    </span>
                                    <?php echo $__env->make('livewire.includes.product-cart-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </td>

                                <td x-data="{ open<?php echo e($cart_item->id); ?>: false }" class="align-middle text-center">
                                    <span x-show="!open<?php echo e($cart_item->id); ?>" @click="open<?php echo e($cart_item->id); ?> = !open<?php echo e($cart_item->id); ?>">
                                    <?php echo e(auth()->user()->account->currency); ?><?php echo e(($cart_item->price)); ?>

                                    </span>

                                    <div x-show="open<?php echo e($cart_item->id); ?>">
                                        <?php echo $__env->make('livewire.includes.product-cart-price', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                </td>

                                <td class="align-middle text-center text-center">
                                    <span class="badge badge-info">
                                        <?php echo e($cart_item->options->stock . ' ' . $cart_item->options->unit); ?>

                                    </span>


                                </td>

                                <td class="align-middle text-center">
                                    <?php echo $__env->make('livewire.includes.product-cart-quantity', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </td>

                                <td class="align-middle text-center">
                                <?php echo e(auth()->user()->account->currency); ?><?php echo e(($cart_item->options->product_discount)); ?>

                                </td>

                                <td class="align-middle text-center">
                                <?php echo e(auth()->user()->account->currency); ?><?php echo e(($cart_item->options->product_tax)); ?>

                                </td>

                                <td class="align-middle text-center">
                                <?php echo e(auth()->user()->account->currency); ?><?php echo e(($cart_item->options->sub_total)); ?>

                                </td>

                                <td class="align-middle text-center">





                                    <a href="#" wire:click.prevent="removeItem('<?php echo e($cart_item->rowId); ?>')" class="btn btn-icon btn-outline-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                        <span class="text-danger">
                            Please search & select products!
                        </span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row justify-content-md-end">
        <div class="col-md-4">
            <div class="table-responsive">
                <table class="table table-striped">
                    <tr>
                        <th>Tax (<?php echo e($global_tax); ?>%)</th>
                        <td>(+)  <?php echo e(auth()->user()->account->currency); ?> <?php echo e((Cart::instance($cart_instance)->tax())); ?></td>
                    </tr>
                    <tr>
                        <th>Discount (<?php echo e($global_discount); ?>%)</th>
                        <td>(-)  <?php echo e(auth()->user()->account->currency); ?> <?php echo e((Cart::instance($cart_instance)->discount())); ?></td>
                    </tr>
                    <tr>
                        <th>Shipping</th>
                        <input type="hidden" value="<?php echo e($shipping); ?>" name="shipping_amount">
                        <td>(+)  <?php echo e(auth()->user()->account->currency); ?> <?php echo e(($shipping)); ?></td>
                    </tr>
                    <tr>
                        <th>Grand Total</th>
                        <?php
                            $total_with_shipping = Cart::instance($cart_instance)->total() + (float) $shipping
                        ?>
                        <th>
                            (=)   <?php echo e(auth()->user()->account->currency); ?> <?php echo e(($total_with_shipping)); ?>

                        </th>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <input type="hidden" name="total_amount" value="<?php echo e($total_with_shipping); ?>">

    <div class="row gx-3 mb-3">
        <div class="col">
            <label for="tax_percentage" class="small mb-1">
                Tax (%)
            </label>

            <input type="number"
                   id="tax_percentage"
                   name="tax_percentage"
                   wire:model.blur="global_tax"
                   class="form-control"
                   min="0" max="100" value="<?php echo e($global_tax); ?>"
                   required
            >
        </div>

        <div class="col">
            <label for="discount_percentage" class="small mb-1">Discount (%)</label>
            <input wire:model.blur="global_discount" type="number" class="form-control" name="discount_percentage" id="discount_percentage" min="0" max="100" value="<?php echo e($global_discount); ?>" required>
        </div>

        <div class="col">
            <label for="shipping_amount" class="small mb-1">Shipping</label>
            <input wire:model.blur="shipping" type="number" class="form-control" name="shipping_amount" id="shipping_amount" min="0" value="0" required step="0.01">
        </div>
    </div>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\product-cart.blade.php ENDPATH**/ ?>
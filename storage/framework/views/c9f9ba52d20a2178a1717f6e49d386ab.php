<div>
    <table class="table table-bordered" id="products_table">
        <thead class="thead-dark">
            <tr>
                <th class="align-middle">Product</th>
                <th class="align-middle text-center">Quantity</th>
                <th class="align-middle text-center">Price</th>
                <th class="align-middle text-center">Total</th>
                <th class="align-middle text-center">Action</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $invoiceProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $invoiceProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="align-middle">
                    <?php if($invoiceProduct['is_saved']): ?>
                        <input type="hidden" name="invoiceProducts[<?php echo e($index); ?>][product_id]" value="<?php echo e($invoiceProduct['product_id']); ?>">

                        <?php echo e($invoiceProduct['product_name']); ?>


                    <?php else: ?>

                        <select wire:model.live="invoiceProducts.<?php echo e($index); ?>.product_id"
                                id="invoiceProducts[<?php echo e($index); ?>][product_id]"
                                class="form-control text-center <?php $__errorArgs = ['invoiceProducts.' . $index . '.product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >

                            <option value="" class="text-center">-- choose product --</option>

                            <?php $__currentLoopData = $allProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($product->id); ?>" class="text-center">
                                    <?php echo e($product->name); ?>


                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>

                        <?php $__errorArgs = ['invoiceProducts.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <em class="text-danger">
                                <?php echo e($message); ?>

                            </em>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php endif; ?>
                </td>

                <td class="align-middle text-center">
                    <?php if($invoiceProduct['is_saved']): ?>
                        <?php echo e($invoiceProduct['quantity']); ?>


                        <input type="hidden"
                               name="invoiceProducts[<?php echo e($index); ?>][quantity]"
                               value="<?php echo e($invoiceProduct['quantity']); ?>"
                        >
                    <?php else: ?>
                        <input type="number"
                               wire:model="invoiceProducts.<?php echo e($index); ?>.quantity"
                               id="invoiceProducts[<?php echo e($index); ?>][quantity]"
                               class="form-control"
                        />
                    <?php endif; ?>
                </td>

                
                <td class="align-middle text-center">
                    <?php if($invoiceProduct['is_saved']): ?>
                        <?php echo e($unit_cost = number_format($invoiceProduct['product_price'], 2)); ?>


                        <input type="hidden"
                               name="invoiceProducts[<?php echo e($index); ?>][unitcost]"
                               value="<?php echo e($unit_cost); ?>"
                        >
                    <?php endif; ?>
                </td>

                
                <td class="align-middle text-center">
                    <?php echo e($product_total = $invoiceProduct['product_price'] * $invoiceProduct['quantity']); ?>


                    <input type="hidden"
                           name="invoiceProducts[<?php echo e($index); ?>][total]"
                           value="<?php echo e($product_total); ?>"
                    >
                </td>

                <td class="align-middle text-center">
                    <?php if($invoiceProduct['is_saved']): ?>
                        <button type="button" wire:click="editProduct(<?php echo e($index); ?>)" class="btn btn-icon btn-outline-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                        </button>

                    <?php elseif($invoiceProduct['product_id']): ?>

                        <button type="button" wire:click="saveProduct(<?php echo e($index); ?>)" class="btn btn-icon btn-outline-success mr-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" /></svg>
                        </button>
                    <?php endif; ?>

                    <button type="button" wire:click="removeProduct(<?php echo e($index); ?>)" class="btn btn-icon btn-outline-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                    </button>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td colspan="4"></td>
                <td class="text-center">
                    <button type="button" wire:click="addProduct" class="btn btn-icon btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    </button>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="align-middle text-end">
                    Subtotal
                </th>
                <td class="text-center">

                <?php echo e(auth()->user()->account->currency); ?><?php echo e(($subtotal)); ?>

                </td>
            </tr>
            <tr>
                <th colspan="4" class="align-middle text-end">
                    Taxes
                </th>
                <td width="150" class="align-middle text-center">
                    <input wire:model.blur="taxes" type="number" id="taxes" class="form-control w-75 d-inline" min="0" max="100">
                    %

                    <?php $__errorArgs = ['taxes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <em class="invalid-feedback">
                        <?php echo e($message); ?>

                    </em>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="align-middle text-end">
                    Total
                </th>
                <td class="text-center">
                    <?php echo e(auth()->user()->account->currency); ?><?php echo e(($total)); ?>

                    <input type="hidden" name="total_amount" value="<?php echo e($total); ?>">
                </td>
            </tr>

        </tbody>
    </table>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\purchase-form.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title' , 'Show Quotation'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-body">
        <div class="container-xl">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                <?php echo e(__('Quotation Details')); ?>

                            </h3>
                        </div>

                        <div class="card-actions btn-actions">
                            <?php if (isset($component)) { $__componentOriginal92bd8517d4e8545d22abaf31073757dd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92bd8517d4e8545d22abaf31073757dd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action.close','data' => ['route' => ''.e(route('quotations.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('action.close'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => ''.e(route('quotations.index')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92bd8517d4e8545d22abaf31073757dd)): ?>
<?php $attributes = $__attributesOriginal92bd8517d4e8545d22abaf31073757dd; ?>
<?php unset($__attributesOriginal92bd8517d4e8545d22abaf31073757dd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92bd8517d4e8545d22abaf31073757dd)): ?>
<?php $component = $__componentOriginal92bd8517d4e8545d22abaf31073757dd; ?>
<?php unset($__componentOriginal92bd8517d4e8545d22abaf31073757dd); ?>
<?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row row-cards mb-3">
                            <div class="col-3">
                                <label for="date" class="small mb-1">
                                    <?php echo e(__('Date')); ?>

                                </label>

                                <input type="text" id="date" class="form-control"
                                    value="<?php echo e($quotation->date->format('d-m-Y')); ?>" disabled>
                            </div>

                            <div class="col-3">
                                <label for="purchase_no" class="small mb-1">
                                    <?php echo e(__('Reference ID')); ?>

                                </label>
                                <input type="text" id="purchase_no" class="form-control"
                                    value="<?php echo e($quotation->reference); ?>" disabled>
                            </div>

                            <div class="col-3">
                                <label for="supplier" class="small mb-1">
                                    <?php echo e(__('Customer Name')); ?>

                                </label>
                                <input type="text" id="supplier" class="form-control"
                                    value="<?php echo e($quotation->customer_name); ?>" disabled>
                            </div>

                            <div class="col-3">
                                <label for="create_by" class="small mb-1">
                                    <?php echo e(__('Tax %')); ?>

                                </label>
                                <input type="text" id="create_by" class="form-control"
                                    value="<?php echo e($quotation->tax_percentage ?? null); ?>" disabled>
                            </div>


                            <div class="col-12">
                                <label for="create_by" class="small mb-1">
                                    <?php echo e(__('Note')); ?>

                                </label>
                                <textarea name="note" id="note" cols="30" rows="2" class="form-control" disabled><?php echo e($quotation->note); ?></textarea>
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th scope="col" class="align-middle text-center">No.</th>
                                            <th scope="col" class="align-middle text-center">Photo</th>
                                            <th scope="col" class="align-middle text-center">Product Name</th>
                                            <th scope="col" class="align-middle text-center">Product Code</th>
                                            <th scope="col" class="align-middle text-center">Current Stock</th>
                                            <th scope="col" class="align-middle text-center">Quantity</th>
                                            <th scope="col" class="align-middle text-center">Price</th>
                                            <th scope="col" class="align-middle text-center">Sub Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $quotation->quotationDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="align-middle text-center"><?php echo e($loop->iteration); ?></td>
                                                <td class="align-middle justify-content-center text-center">
                                                    <div style="max-height: 80px; max-width: 80px;">
                                                        <img class="img-fluid"
                                                            src="<?php echo e($item->product->product_image ? asset('storage/' . $item->product->product_image) : asset('assets/img/products/default.webp')); ?>">
                                                    </div>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <?php echo e($item->product->name); ?>

                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="badge bg-indigo-lt">
                                                        <?php echo e($item->product->code); ?>

                                                    </span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="badge bg-primary-lt">
                                                        <?php echo e($item->product->quantity); ?>

                                                    </span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="badge bg-primary-lt">
                                                        <?php echo e($item->quantity); ?>

                                                    </span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <?php echo e(number_format($item->unitcost, 2)); ?>

                                                </td>
                                                <td class="align-middle text-center">
                                                    <?php echo e(number_format($item->total, 2)); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        
                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Created By
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php echo e($quotation->user->name); ?>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Total
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php echo e(number_format($quotation->total_amount, 2)); ?>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Tax
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php echo e(number_format($quotation->tax_amount, 2)); ?>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Shipping
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php echo e(number_format($quotation->shipping_amount, 2)); ?>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Discount
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php echo e(number_format($quotation->discount_amount, 2)); ?>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="align-middle text-end" colspan="7">
                                                Status
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php if($quotation->status->value == 1): ?>
                                                    <span class="badge bg-success-lt">
                                                        Completed
                                                    </span>
                                                <?php elseif($quotation->status->value == 0): ?>
                                                    <span class="badge bg-warning-lt">
                                                        Pending
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-lt">
                                                        Cancel
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        
                        <?php if($quotation->status->value == 0): ?>
                            <div class="col-4 float-right my-4">
                                <form action="<?php echo e(route('quotations.update', $quotation->uuid)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i>
                                        Complete Quotation
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\quotations\show.blade.php ENDPATH**/ ?>
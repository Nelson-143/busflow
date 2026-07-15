<?php $__env->startSection('title' , 'Show Due'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                <?php echo e(__('Due Order Details')); ?>

                            </h3>
                        </div>
                        <div class="card-actions btn-actions">
                            <div class="dropdown">
                                <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <!-- Download SVG icon from http://tabler-icons.io/i/dots-vertical -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path><path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path><path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path></svg>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" style="">
                                    <a href="<?php echo e(route('due.edit', $order)); ?>" class="dropdown-item text-warning">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                                        <?php echo e(__('Edit Order')); ?>

                                    </a>
                                </div>
                            </div>
                            <?php if (isset($component)) { $__componentOriginal92bd8517d4e8545d22abaf31073757dd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92bd8517d4e8545d22abaf31073757dd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action.close','data' => ['route' => ''.e(route('due.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('action.close'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => ''.e(route('due.index')).'']); ?>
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
                            <div class="col">
                                <label for="order_date" class="form-label required">
                                    <?php echo e(__('Order Date')); ?>

                                </label>
                                <input type="text"
                                       id="order_date"
                                       class="form-control"
                                       value="<?php echo e($order->order_date->format('d-m-Y')); ?>"
                                       disabled
                                >
                            </div>

                            <div class="col">
                                <label for="invoice_no" class="form-label required">
                                    <?php echo e(__('Invoice No.')); ?>

                                </label>
                                <input type="text"
                                       id="invoice_no"
                                       class="form-control"
                                       value="<?php echo e($order->invoice_no); ?>"
                                       disabled
                                >
                            </div>

                            <div class="col">
                                <label for="customer" class="form-label required">
                                    <?php echo e(__('Customer')); ?>

                                </label>
                                <input type="text"
                                       id="customer"
                                       class="form-control"
                                       value="<?php echo e($order->customer->name); ?>"
                                       disabled
                                >
                            </div>

                            <div class="col">
                                <label for="payment_type" class="form-label required">
                                    <?php echo e(__('Payment Type')); ?>

                                </label>
                                <input type="text" id="payment_type" class="form-control" value="<?php echo e($order->payment_type); ?>" disabled>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col" class="align-middle text-center">No.</th>
                                    <th scope="col" class="align-middle text-center">Photo</th>
                                    <th scope="col" class="align-middle text-center">Product Name</th>
                                    <th scope="col" class="align-middle text-center">Product Code</th>
                                    <th scope="col" class="align-middle text-center">Quantity</th>
                                    <th scope="col" class="align-middle text-center">Price</th>
                                    <th scope="col" class="align-middle text-center">Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="align-middle text-center">
                                            <?php echo e($loop->iteration); ?>

                                        </td>
                                        <td class="align-middle text-center">
                                            <div style="max-height: 80px; max-width: 80px;">
                                                <img
                                                    class="img-fluid"
                                                    src="<?php echo e($item->product->product_image
                                                        ? asset('storage/'.$item->product->product_image)
                                                        : asset('assets/img/products/default.webp')); ?>"
                                                >
                                            </div>
                                        </td>
                                        <td class="align-middle text-center">
                                            <?php echo e($item->product->name); ?>

                                        </td>
                                        <td class="align-middle text-center">
                                            <?php echo e($item->product->code); ?>

                                        </td>
                                        <td class="align-middle text-center">
                                            <?php echo e($item->quantity); ?>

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
                                        <td colspan="6" class="text-end">
                                            Payed amount
                                        </td>
                                        <td class="text-center"><?php echo e(number_format($order->pay, 2)); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end">Due</td>
                                        <td class="text-center"><?php echo e(number_format($order->due, 2)); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end">VAT</td>
                                        <td class="text-center"><?php echo e(number_format($order->vat, 2)); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end">Total</td>
                                        <td class="text-center"><?php echo e(number_format($order->total, 2)); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-due">
                            <?php echo e(__('Pay Due')); ?>

                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php echo $__env->make('partials._modal_due', $order, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\due\show.blade.php ENDPATH**/ ?>
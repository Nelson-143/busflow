<?php dd(11); ?>
<?php $__env->startSection('content'); ?>
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></div>
                        <?php echo e(__('Purchase Details')); ?>

                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4">
    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">
                    <?php echo e(__('Information Supplier')); ?>

                </div>
                <div class="card-body">
                    <!-- Form Row -->
                    <div class="row gx-3 mb-3">
                        <!-- Form Group (supplier name) -->
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Name')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->supplier->name); ?></div>
                        </div>
                        <!-- Form Group (supplier email) -->
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Email')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->supplier->email); ?></div>
                        </div>
                    </div>
                    <!-- Form Row -->
                    <div class="row gx-3 mb-3">
                        <!-- Form Group (supplier phone number) -->
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Phone')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->supplier->phone); ?></div>
                        </div>
                        <!-- Form Group (order date) -->
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Order Date')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->purchase_date); ?></div>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('No Purchase')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->purchase_no); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Total')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->total_amount); ?></div>
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Created By')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->user_created->name); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="small mb-1"><?php echo e(__('Updated By')); ?></label>
                            <div class="form-control form-control-solid"><?php echo e($purchase->user_updated ? $purchase->user_updated->name : '-'); ?></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label  class="small mb-1"><?php echo e(__('Address')); ?></label>
                        <div class="form-control form-control-solid"><?php echo e($purchase->supplier->address); ?></div>
                    </div>

                    <?php if($purchase->purchase_status == 0): ?>
                    <form action="<?php echo e(route('purchases.updatePurchase')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('put'); ?>
                        <input type="hidden" name="id" value="<?php echo e($purchase->id); ?>">
                        <!-- Submit button -->
                        <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this purchase?')">Approve Purchase<?php echo e(__('')); ?></button>
                        <a class="btn btn-primary" href="<?php echo e(URL::previous()); ?>"><?php echo e(__('Back')); ?></a>
                    </form>
                    <?php else: ?>
                    <a class="btn btn-primary" href="<?php echo e(URL::previous()); ?>"><?php echo e(__('Back')); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card mb-4 mb-xl-0">
                <div class="card-header">
                    <?php echo e(__('List Product')); ?>

                </div>

                <div class="card-body">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col"><?php echo e(__('Photo')); ?></th>
                                        <th scope="col"><?php echo e(__('Product Name')); ?></th>
                                        <th scope="col"><?php echo e(__('Product Code')); ?></th>
                                        <th scope="col"><?php echo e(__('Current Stock')); ?></th>
                                        <th scope="col"><?php echo e(__('Quantity')); ?></th>
                                        <th scope="col"><?php echo e(__('Price')); ?></th>
                                        <th scope="col"><?php echo e(__('Total')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $purchaseDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td scope="row"><?php echo e($loop->iteration); ?></td>
                                        <td scope="row">
                                            <div style="max-height: 80px; max-width: 80px;">
                                                <img class="img-fluid"  src="<?php echo e($item->product->product_image ? asset('storage/products/'.$item->product->product_image) : asset('assets/img/products/default.webp')); ?>">
                                            </div>
                                        </td>
                                        <td scope="row"><?php echo e($item->product->product_name); ?></td>
                                        <td scope="row"><?php echo e($item->product->product_code); ?></td>
                                        <td scope="row"><span class="btn btn-warning"><?php echo e($item->product->stock); ?></span></td>
                                        <td scope="row"><span class="btn btn-success"><?php echo e($item->quantity); ?></span></td>
                                        <td scope="row"><?php echo e($item->unitcost); ?></td>
                                        <td scope="row">
                                            <span  class="btn btn-primary"><?php echo e($item->total); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\purchases\details-purchase.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title'); ?>
    Damaged Products<?php echo e(__('')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('Damage'); ?>

<!--- try me --->
<div class="page-body">
        <div class="container-xl">
            <?php if($products->isEmpty()): ?>
            <div class="alert alert-warning">
                <h3 class="mb-1">No products available</h3>
                <p>It seems there are no products available at the moment. Try adding new products later.</p>
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">Add Product</a>
                <div style="padding-top:10px; text-align: center;">
                    <a href="<?php echo e(route('products.import.view')); ?>" class="btn btn-primary">Import Products</a>
                </div>
            </div>
            <?php else: ?>

            <div class="container-xl">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <h3 class="mb-1">Success</h3>
                        <p><?php echo e(session('success')); ?></p>

                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                <?php endif; ?>
                <div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><?php echo e(__('Damaged Products')); ?>

        <script src="https://cdn.lordicon.com/lordicon.js"></script>
<lord-icon
    src="https://cdn.lordicon.com/peulpjhz.json"
    trigger="hover"
    style="width:50px;height:50px">
</lord-icon>
        </h4>
    </div>

    <!-- Damaged Products Form -->
    <form method="POST" action="<?php echo e(route('stock.damaged.post')); ?>" class="card-body mb-0">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
        <div class="col-md-3">
            <label for="product_id" class="form-label"><?php echo e(__('Product')); ?></label>
            <select name="product_id" class="form-select" required>
                <?php if($products->isNotEmpty()): ?>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($product->id); ?>" <?php echo e(old('product_id') == $product->id ? 'selected' : ''); ?>>
                            <?php echo e($product->name); ?> (<?php echo e(__('Remaining')); ?>: <?php echo e($product->remaining_quantity); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <option value="" disabled selected><?php echo e(__('No products available')); ?></option>
                <?php endif; ?>
            </select>
        </div>
            <div class="col-md-3">
                <label for="location" class="form-label"><?php echo e(__('Location')); ?></label>
                <select name="location_id" class="form-select" required id="location-select">
                    <option value="" disabled selected><?php echo e(__('Select Location')); ?></option>
                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($location->id); ?>" data-name="<?php echo e($location->name); ?>"><?php echo e($location->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="quantity" class="form-label"><?php echo e(__('Quantity')); ?></label>
                <input type="number" name="quantity" class="form-control" min="1" required id="damage-quantity">
            </div>
            <div class="col-md-3">
                <label for="reason" class="form-label"><?php echo e(__('Reason')); ?></label>
                <input type="text" name="reason" class="form-control">
            </div>
            <div class="col-md-12 d-flex align-items-end mt-3">
                <button type="submit" class="btn btn-primary w-100"><?php echo e(__('Record Damaged Product')); ?></button>
            </div>

            <!-- Damage overlay -->
<div id="damage-overlay" style="display:none; position:absolute; inset:0; background:rgba(255,255,255,0.92); border-radius:0.375rem; z-index:100; flex-direction:column; align-items:center; justify-content:center; gap:12px;">
    <lord-icon
        src="https://cdn.lordicon.com/ypnsnhgh.json"
        trigger="loop"
        colors="primary:#121331,secondary:#a5e830"
        style="width:100px;height:100px">
    </lord-icon>
    <p style="font-size:15px; font-weight:500; margin:0;"><?php echo e(__('Recording damage')); ?></p>
    <p style="font-size:13px; color:#6c757d; margin:0;"><?php echo e(__('Please wait')); ?>...</p>
</div>
        </div>
    </form>

    <!-- Damaged Products Table -->
    <div class="table-responsive card-table-container">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-light">
                <tr>
                    <th class="text-center"><?php echo e(__('No.')); ?></th>
                    <th class="text-center"><?php echo e(__('Product')); ?></th>
                    <th class="text-center"><?php echo e(__('Location')); ?></th>
                    <th class="text-center"><?php echo e(__('Quantity')); ?></th>
                    <th class="text-center"><?php echo e(__('Reason')); ?></th>
                    <th class="text-center"><?php echo e(__('Date')); ?></th>
                    <th class="text-center"><?php echo e(__('Action')); ?></th>


                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $damagedProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $damaged): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="align-middle text-center"><?php echo e($loop->iteration); ?></td>

                        <td class="align-middle text-center"><?php echo e(optional($damaged->product)->name ?? 'N/A'); ?></td>
                        <td class="align-middle text-center"><?php echo e(optional($damaged->location)->name ?? 'N/A'); ?></td>

                        <td class="align-middle text-center"><?php echo e($damaged->quantity); ?></td>
                        <td class="align-middle text-center"><?php echo e($damaged->reason ?? 'N/A'); ?></td>
                        <td class="align-middle text-center"><?php echo e($damaged->created_at->format('Y-m-d')); ?></td>
                        <td class="align-middle text-center">
                            <form method="POST" action="<?php echo e(route('stock.damaged.delete', $damaged->id)); ?>" onsubmit="return confirm('<?php echo e(__('Are you sure to delete this damaged record?')); ?>')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm"><?php echo e(__('Delete')); ?></button>
                            </form>
                        </td>
                    </tr>


                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                    <td colspan="7" class="text-center py-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-mood-sad">

                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M9 10l.01 0" />
                                <path d="M15 10l.01 0" />
                                <path d="M9.5 15.25a3.5 3.5 0 0 1 5 0" />
                            </svg>
                            <p class="mt-2"><?php echo e(__('Sorry, no damaged products found.')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

            </div>
        <?php endif; ?>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.querySelector('select[name="product_id"]');
    const locationSelect = document.getElementById('location-select');
    const quantityInput = document.getElementById('damage-quantity');
    const productLocations = <?php echo json_encode($products->mapWithKeys(function($product) {
        return [$product->id => $product->productLocations->mapWithKeys(function($pl) {
            return [$pl->location_id => $pl->available_quantity ?? $pl->quantity];
        })];
    }), 15, 512) ?>;

    function updateLocationOptions() {
        const productId = productSelect.value;
        const locationStocks = productLocations[productId] || {};
        
        Array.from(locationSelect.options).forEach(option => {
            if (option.value) {
                const qty = locationStocks[option.value] || 0;
                const locationName = option.dataset.name;
                option.textContent = locationName + ' (Qty: ' + qty + ')';
            } else {
                option.textContent = '<?php echo e(__('Select Location')); ?>';
            }
        });
    }

    productSelect.addEventListener('change', updateLocationOptions);
    updateLocationOptions();
});

document.querySelector('form[action="<?php echo e(route('stock.damaged.post')); ?>"]').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var overlay = document.getElementById('damage-overlay');
    overlay.style.display = 'flex';

    setTimeout(function() {
        form.submit();
    }, 3000);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\stock\damaged.blade.php ENDPATH**/ ?>
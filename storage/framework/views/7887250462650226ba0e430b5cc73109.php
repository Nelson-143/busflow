<?php $__env->startSection('title'); ?>
    <?php echo e(__('Stock Transfer')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('me'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('me'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('stocktrans'); ?>
<!-- Stock Transfer Page -->
<div class="page-body">
    <div class="container-xl">
        <!-- No Products Available Alert -->
        <?php if($products->isEmpty()): ?>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="alert alert-warning shadow-sm p-4 rounded" role="alert">
                        <h3 class="mb-3 text-center">No Products Available</h3>
                        <p class="text-muted text-center">
                            It seems there are no products available at the moment. Try adding new products later.
                        </p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary"><?php echo e(__('Add Product')); ?></a>

                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Success Alert -->
                <?php if(session('success')): ?>
                    <div class="col-md-12">
                        <div class="alert alert-success shadow-sm p-4 rounded" role="alert">
                            <h3 class="mb-3">Success</h3>
                            <p><?php echo e(session('success')); ?></p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Stock Transfer Table -->
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><?php echo e(__('Stock Transfer')); ?></h4>
                            <div class="btn-group" role="group">
                                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary me-2"><?php echo e(__('Add Product')); ?></a>

                            </div>
                        </div>
                        <div class="card-body">
                        <div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><?php echo e(__('Transfer Products')); ?>

        <script src="https://cdn.lordicon.com/lordicon.js"></script>
<lord-icon
    src="https://cdn.lordicon.com/amfpjnmb.json"
    trigger="hover"
    style="width:50px;height:50px">
</lord-icon>
        </h4>

        <div class="btn-group">
            <div class="dropdown">
                <a href="#" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?php if (isset($component)) { $__componentOriginal7b39e34b8b3f551d27fba5149bc44050 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b39e34b8b3f551d27fba5149bc44050 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon.vertical-dots','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon.vertical-dots'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7b39e34b8b3f551d27fba5149bc44050)): ?>
<?php $attributes = $__attributesOriginal7b39e34b8b3f551d27fba5149bc44050; ?>
<?php unset($__attributesOriginal7b39e34b8b3f551d27fba5149bc44050); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7b39e34b8b3f551d27fba5149bc44050)): ?>
<?php $component = $__componentOriginal7b39e34b8b3f551d27fba5149bc44050; ?>
<?php unset($__componentOriginal7b39e34b8b3f551d27fba5149bc44050); ?>
<?php endif; ?>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a href="<?php echo e(route('stock.damaged')); ?>" class="dropdown-item">
                        <?php if (isset($component)) { $__componentOriginal6315a526d124ee5b3ba861082d11f72e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6315a526d124ee5b3ba861082d11f72e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon.plus','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon.plus'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6315a526d124ee5b3ba861082d11f72e)): ?>
<?php $attributes = $__attributesOriginal6315a526d124ee5b3ba861082d11f72e; ?>
<?php unset($__attributesOriginal6315a526d124ee5b3ba861082d11f72e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6315a526d124ee5b3ba861082d11f72e)): ?>
<?php $component = $__componentOriginal6315a526d124ee5b3ba861082d11f72e; ?>
<?php unset($__componentOriginal6315a526d124ee5b3ba861082d11f72e); ?>
<?php endif; ?> <?php echo e(__('Create Damage Product')); ?>

                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Transfer Form -->
    <form method="POST" action="<?php echo e(route('stock.transfer')); ?>" class="card-body mb-0">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
        <div class="col-md-3">
    <label for="product_id" class="form-label"><?php echo e(__('Product')); ?></label>
    <select name="product_id" class="form-select" required>
        <?php if($products->isNotEmpty()): ?>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($product->id); ?>" <?php echo e(old('product_id') == $product->id ? 'selected' : ''); ?>>
                    <?php echo e($product->name); ?> (Total: <?php echo e($product->total_quantity); ?>)
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <option value="" disabled selected><?php echo e(__('No products available')); ?></option>
        <?php endif; ?>
    </select>
</div>


<div class="col-md-3">
    <label for="from_location_id" class="form-label"><?php echo e(__('From Location')); ?></label>
    <select name="from_location_id" id="from_location_id" class="form-select" required>
        <option value="" disabled selected><?php echo e(__('Select Location')); ?></option>
        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($location->id); ?>" data-name="<?php echo e($location->name); ?>">
                <?php echo e($location->name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div class="col-md-3">
    <label for="to_location_id" class="form-label"><?php echo e(__('To Location')); ?></label>
    <select name="to_location_id" id="to_location_id" class="form-select" required>
        <option value="" disabled selected><?php echo e(__('Select Location')); ?></option>
        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($location->id); ?>" data-name="<?php echo e($location->name); ?>">
                <?php echo e($location->name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
            <div class="col-md-2">
                <label for="quantity" class="form-label"><?php echo e(__('Quantity')); ?></label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><?php echo e(__('Transfer')); ?></button>
            </div>

            <!-- Transfer overlay -->
<div id="transfer-overlay" style="display:none; position:absolute; inset:0; background:rgba(255,255,255,0.92); border-radius:var(--bs-card-border-radius, 0.375rem); z-index:100; flex-direction:column; align-items:center; justify-content:center; gap:12px;">
    <lord-icon
        src="https://cdn.lordicon.com/byupthur.json"
        trigger="loop"
        state="loop-cycle"
        colors="primary:#000000"
        style="width:100px;height:100px">
    </lord-icon>
    <p style="font-size:15px; font-weight:500; margin:0;"><?php echo e(__('Transferring stock')); ?></p>
    <p style="font-size:13px; color:#6c757d; margin:0;"><?php echo e(__('Please wait')); ?>...</p>
</div>
        </div>

    </form>

    <!-- Stock Transfers Table -->
   <!-- Stock Transfers Table -->
<div class="table-responsive card-table-container">
    <table class="table table-bordered table-hover datatable">
        <thead class="table-light">
            <tr>
                <th class="text-center"><?php echo e(__('No.')); ?></th>
                <th class="text-center"><?php echo e(__('Product')); ?></th>
                <th class="text-center"><?php echo e(__('From Location')); ?></th>
                <th class="text-center"><?php echo e(__('To Location')); ?></th>
                <th class="text-center"><?php echo e(__('Quantity')); ?></th>
                <th class="text-center"><?php echo e(__('Date')); ?></th>
                <th class="text-center"><?php echo e(__('Action')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $stockTransfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transfer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="align-middle text-center"><?php echo e($loop->iteration); ?></td>
                    <td class="align-middle text-center"><?php echo e(optional($transfer->product)->name ?? 'N/A'); ?></td>
                    <td class="align-middle text-center"><?php echo e(optional($transfer->fromLocation)->name ?? 'N/A'); ?></td>
                    <td class="align-middle text-center"><?php echo e(optional($transfer->toLocation)->name ?? 'N/A'); ?></td>

                    <td class="align-middle text-center"><?php echo e($transfer->quantity ?? 0); ?></td>
                    <td class="align-middle text-center"><?php echo e($transfer->created_at ? $transfer->created_at->format('Y-m-d') : 'N/A'); ?></td>
                    <td class="align-middle text-center">
                        <?php if($transfer && $transfer->id): ?>
                            <?php if (isset($component)) { $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.delete','data' => ['class' => 'btn-icon','route' => ''.e(route('stock.transfer.delete', $transfer->id)).'','onclick' => 'return confirm(\''.e(__('Are you sure to delete this transfer?')).'\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn-icon','route' => ''.e(route('stock.transfer.delete', $transfer->id)).'','onclick' => 'return confirm(\''.e(__('Are you sure to delete this transfer?')).'\')']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $attributes = $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $component = $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <p><?php echo e(__('Sorry, no stock transfers found.')); ?></p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.querySelector('select[name="product_id"]');
    const fromLocationSelect = document.getElementById('from_location_id');
    const toLocationSelect = document.getElementById('to_location_id');
    const productLocations = <?php echo json_encode($products->mapWithKeys(function($product) {
        return [$product->id => $product->productLocations->mapWithKeys(function($pl) {
            return [$pl->location_id => $pl->quantity];
        })];
    }), 15, 512) ?>;

    function updateLocationOptions() {
        const productId = productSelect.value;
        const locationStocks = productLocations[productId] || {};
        
        [fromLocationSelect, toLocationSelect].forEach(select => {
            Array.from(select.options).forEach(option => {
                if (option.value) {
                    const qty = locationStocks[option.value] || 0;
                    const locationName = option.dataset.name;
                    option.textContent = locationName + ' (Qty: ' + qty + ')';
                } else {
                    option.textContent = '<?php echo e(__('Select Location')); ?>';
                }
            });
        });
    }

    productSelect.addEventListener('change', updateLocationOptions);
    updateLocationOptions();
});

document.querySelector('form[action="<?php echo e(route('stock.transfer')); ?>"]').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var overlay = document.getElementById('transfer-overlay');
    overlay.style.display = 'flex';

    setTimeout(function() {
        form.submit();
    }, 3000);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\stock\transfer.blade.php ENDPATH**/ ?>
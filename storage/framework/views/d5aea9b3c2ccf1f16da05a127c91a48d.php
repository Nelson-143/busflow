<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="row align-items-center g-2">
                <div class="col">
                    <h2 class="page-title">Stock Locations</h2>
                    <div class="text-secondary">Adjust stock per location. Each saved product total is recalculated from its locations.</div>
                </div>
                <div class="col-auto">
                    <button type="button" wire:click="addLocation" class="btn btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Add Location
                    </button>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <div><?php echo e(session('success')); ?></div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        <?php endif; ?>

        <?php
            $hasUnsavedLocations = collect($locations)->contains(fn ($location) => empty($location['id']));
        ?>

        <?php if($hasUnsavedLocations): ?>
            <div class="alert alert-info" role="alert">
                Save the new location names before adjusting product quantities for them.
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Locations</h3>
                        <div class="card-actions">
                            <button type="button" wire:click="saveLocations" class="btn btn-primary" wire:loading.attr="disabled">
                                Save Locations
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Location Name</th>
                                    <th class="text-center w-1">Default</th>
                                    <th class="text-center w-1">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr wire:key="location-row-<?php echo e($location['key']); ?>">
                                        <td>
                                            <input wire:model.live.debounce.300ms="locations.<?php echo e($index); ?>.name"
                                                class="form-control <?php $__errorArgs = ['locations.' . $index . '.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                placeholder="Location name">
                                            <?php $__errorArgs = ['locations.' . $index . '.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </td>
                                        <td class="text-center">
                                            <input type="radio"
                                                class="form-check-input m-0"
                                                name="default_location"
                                                wire:click="setDefaultLocation('<?php echo e($location['key']); ?>')"
                                                <?php if($location['is_default']): echo 'checked'; endif; ?>>
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                wire:click="removeLocation(<?php echo e($index); ?>)"
                                                class="btn btn-icon btn-outline-danger"
                                                <?php if(count($locations) <= 1): echo 'disabled'; endif; ?>
                                                onclick="return confirm('Remove this location? Product totals will be recalculated from the remaining locations after saving.')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 7l16 0" />
                                                    <path d="M10 11l0 6" />
                                                    <path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Product Stock Adjustment</h3>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th class="text-center"><?php echo e($location['name'] ?: 'New Location'); ?></th>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <th class="text-center">Location Total</th>
                                    <th class="text-center">Saved Total</th>
                                    <th class="text-center">Difference</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $locationTotal = $this->productLocationTotal($product->id);
                                        $difference = $locationTotal - (float) $product->quantity;
                                        $isEditing = $editingProductId === $product->id;
                                    ?>
                                    <tr wire:key="product-row-<?php echo e($product->id); ?>">
                                        <td>
                                            <div class="fw-semibold"><?php echo e($product->name); ?></div>
                                            <div class="text-secondary small"><?php echo e($product->code); ?></div>
                                        </td>

                                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <td class="text-center" style="min-width: 140px;">
                                                <input type="number"
                                                    min="0"
                                                    step="0.01"
                                                    wire:model.live.debounce.300ms="productQuantities.<?php echo e($product->id); ?>.<?php echo e($location['key']); ?>"
                                                    class="form-control text-end"
                                                    <?php if(!$isEditing || empty($location['id'])): echo 'disabled'; endif; ?>>
                                            </td>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <td class="text-center fw-semibold"><?php echo e(number_format($locationTotal, 2)); ?></td>
                                        <td class="text-center"><?php echo e(number_format($product->quantity, 2)); ?></td>
                                        <td class="text-center">
                                            <?php if(abs($difference) < 0.00001): ?>
                                                <span class="badge bg-success-lt">Matched</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-lt"><?php echo e($difference > 0 ? '+' : ''); ?><?php echo e(number_format($difference, 2)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if($isEditing): ?>
                                                <button type="button"
                                                    wire:click="fillProductDefault(<?php echo e($product->id); ?>)"
                                                    class="btn btn-outline-secondary btn-sm"
                                                    <?php if($hasUnsavedLocations): echo 'disabled'; endif; ?>>
                                                    Reset
                                                </button>
                                                <button type="button"
                                                    wire:click="cancelProductEdit"
                                                    class="btn btn-outline-secondary btn-sm">
                                                    Cancel
                                                </button>
                                                <button type="button"
                                                    wire:click="saveProductStock(<?php echo e($product->id); ?>)"
                                                    class="btn btn-primary btn-sm"
                                                    wire:loading.attr="disabled"
                                                    <?php if($hasUnsavedLocations): echo 'disabled'; endif; ?>>
                                                    Save
                                                </button>
                                            <?php else: ?>
                                                <button type="button"
                                                    wire:click="editProduct(<?php echo e($product->id); ?>)"
                                                    class="btn btn-outline-primary btn-sm"
                                                    <?php if($hasUnsavedLocations): echo 'disabled'; endif; ?>>
                                                    Edit
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="<?php echo e(count($locations) + 5); ?>" class="text-center text-secondary">
                                            No products found.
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
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\location-setup.blade.php ENDPATH**/ ?>
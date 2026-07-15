<div>
    <div class="page-body">
        <div class="container-xl">
            <!-- Toast Notification -->
            <?php if($showToast): ?>
                <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
                    <div class="toast align-items-center text-white bg-<?php echo e($toastType === 'success' ? 'success' : 'danger'); ?> border-0 show" role="alert">
                        <div class="d-flex">
                            <div class="toast-body">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <?php if($toastType === 'success'): ?>
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10" />
                                    <?php else: ?>
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 8v4m0 4h.01" />
                                        <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                    <?php endif; ?>
                                </svg>
                                <?php echo e($toastMessage); ?>

                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row row-cards">
                <!-- Left Column - Cart Section -->
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo e(__('New Order')); ?></h3>
                            <div class="ms-auto">
                                <div class="btn-group">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <button wire:click="switchTab(<?php echo e($i); ?>)"
                                                class="btn <?php echo e($activeTab === $i ? 'btn-danger active-tab' : 'btn-outline-primary'); ?> btn-sm">
                                            Tab <?php echo e($i); ?>

                                        </button>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Order Info Row -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label"><?php echo e(__('Date')); ?> <span class="text-danger">*</span></label>
                                    <input wire:model="purchaseDate" type="date" class="form-control" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label"><?php echo e(__('Customer')); ?> <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input wire:model.live.debounce.300ms="searchCustomer"
                                               type="text"
                                               class="form-control"
                                               placeholder="Search customers...">
                                        <select wire:model="selectedCustomers.<?php echo e($activeTab); ?>" class="form-select" required>
                                            <option value="">Select Customer</option>
                                            <?php $__currentLoopData = $filteredCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($customer->id); ?>"><?php echo e($customer->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <button type="button" class="btn btn-outline-secondary" wire:click="openCreateCustomerModal" title="Add New Customer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 5l0 14" />
                                                <path d="M5 12l14 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Cart Table - Responsive -->
                            <div class="table-responsive">
                                <h4 class="mb-3">Cart (Tab <?php echo e($activeTab); ?>)</h4>
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th class="d-none d-md-table-cell">Location</th>
                                            <th>Price</th>
                                            <th>Discount Price</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $currentCart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td class="align-middle">
                                                    <strong><?php echo e($item->name); ?></strong>
                                                    <small class="d-block d-md-none text-muted">
                                                        <?php if($item->options['shelf_product_id'] ?? false): ?>
                                                            📦 Shelf
                                                        <?php else: ?>
                                                            📍 <?php echo e($item->options['location_id'] ? ($locations->where('id', $item->options['location_id'])->first()->name ?? 'N/A') : 'N/A'); ?>

                                                        <?php endif; ?>
                                                    </small>
                                                </td>
                                                <td class="align-middle d-none d-md-table-cell">
                                                    <?php if($item->options['shelf_product_id'] ?? false): ?>
                                                        <span class="badge bg-info">Shelf</span>
                                                    <?php else: ?>
                                                        <?php
                                                            $locationId = $item->options['location_id'];
                                                            $location = $locations->where('id', $locationId)->first();
                                                        ?>
                                                        <?php echo e($location ? $location->name : 'N/A'); ?>

                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle"><?php echo e(number_format($item->price, 2)); ?></td>
                                                <td class="align-middle">
                                                    <input type="number"
                                                           wire:change="updateDiscount('<?php echo e($item->rowId); ?>', $event.target.value)"
                                                           value="<?php echo e($cartDiscounts[$item->rowId] ?? $item->price); ?>"
                                                           min="0"
                                                           step="0.01"
                                                           class="form-control form-control-sm"
                                                           style="width: 100px;">
                                                </td>
                                                <td class="align-middle" style="width: 80px;">
                                                    <input type="number"
                                                           wire:change="updateCart('<?php echo e($item->rowId); ?>', $event.target.value)"
                                                           value="<?php echo e($cartQty[$item->rowId] ?? $item->qty); ?>"
                                                           min="1"
                                                           class="form-control form-control-sm">
                                                </td>
                                                <td class="align-middle"><?php echo e(number_format($item->subtotal, 2)); ?></td>
                                                <td class="align-middle text-center">
                                                    <button wire:click="removeFromCart('<?php echo e($item->rowId); ?>')"
                                                            class="btn btn-icon btn-danger btn-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-5 text-muted">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                        <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                        <path d="M17 17h-11v-14h-2" />
                                                        <path d="M6 5l14 1l-1 7h-13" />
                                                    </svg>
                                                    <p class="mt-2">Cart is empty</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <?php if($currentCart->count() > 0): ?>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                                                <td colspan="2"><strong><?php echo e(number_format(Cart::instance('customer' . $activeTab)->subtotalFloat(), 2)); ?></strong></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-end"><strong>Tax (<?php echo e($taxRate); ?>%)</strong></td>
                                                <td colspan="2"><strong><?php echo e(number_format($currentCart->sum(fn($item) => ($item->options['tax'] ?? 0) * $item->qty), 2)); ?></strong></td>
                                                <td></td>
                                            </tr>
                                            <tr class="table-primary">
                                                <td colspan="4" class="text-end"><strong>Total</strong></td>
                                                <td colspan="2"><strong><?php echo e(number_format(Cart::instance('customer' . $activeTab)->subtotalFloat() + $currentCart->sum(fn($item) => ($item->options['tax'] ?? 0) * $item->qty), 2)); ?></strong></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    <?php endif; ?>
                                </table>
                            </div>

                            <div class="card-footer text-end mt-3">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                                    Add Custom
                                </button>
                                <button wire:click="openPaymentModal"
                                        class="btn btn-success <?php echo e($currentCart->count() > 0 ? '' : 'disabled'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        <path d="M7 11l10 0" />
                                        <path d="M9 15l2 0" />
                                    </svg>
                                    Checkout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Products Section -->
                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Products</h3>
                            <div class="ms-auto">
                                <div class="btn-group">
                                    <button wire:click="toggleProductView('all')"
                                            class="btn <?php echo e($productView === 'all' ? 'btn-success active-product-view' : 'btn-outline-success'); ?> btn-sm">
                                        All
                                    </button>
                                    <button wire:click="toggleProductView('shelf')"
                                            class="btn <?php echo e($productView === 'shelf' ? 'btn-info active-product-view' : 'btn-outline-info'); ?> btn-sm">
                                        Shelf
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <input wire:model.live.debounce.500ms="searchProduct"
                                   type="text"
                                   class="form-control mb-3"
                                   placeholder="Search products...">

                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                <table class="table table-hover">
                                    <thead class="sticky-top bg-white">
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-center">Stock</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-center"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $filteredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <?php
                                                $shelfProduct = $productView === 'shelf' ? ($shelfProducts[$index] ?? null) : null;
                                                $stock = $productView === 'shelf' && $shelfProduct
                                                    ? $shelfProduct->quantity
                                                    : ($product->quantity ?? 0);
                                                $price = $productView === 'shelf' && $shelfProduct
                                                    ? $shelfProduct->unit_price
                                                    : $product->selling_price;
                                                $unit = $productView === 'shelf' && $shelfProduct
                                                    ? $shelfProduct->unit_name
                                                    : ($product->unit ? $product->unit->name : 'Pc');
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo e($product->name); ?></strong>
                                                    <small class="d-block text-muted"><?php echo e($unit); ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($productView === 'shelf' && $shelfProduct): ?>
                                                        <div class="d-flex flex-column">
                                                            <input type="number"
                                                                   wire:model.live.debounce.500ms="shelfQuantities.<?php echo e($product->id); ?>"
                                                                   class="form-control form-control-sm mb-1"
                                                                   style="width: 80px;">
                                                            <button wire:click="updateShelfStock(<?php echo e($product->id); ?>, <?php echo e($shelfQuantities[$product->id] ?? 0); ?>)"
                                                                    class="btn btn-sm btn-outline-primary">
                                                                Update
                                                            </button>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="badge <?php echo e($stock > 10 ? 'bg-success' : ($stock > 0 ? 'bg-warning' : 'bg-danger')); ?>">
                                                            <?php echo e(number_format($stock, 0)); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end"><?php echo e(number_format($price, 2)); ?></td>
                                                <td class="text-center">
                                                    <?php if($productView === 'shelf' && $shelfProduct): ?>
                                                        <button wire:click="addToCart(<?php echo e($product->id); ?>, <?php echo e($shelfProduct->id); ?>)"
                                                                class="btn btn-icon btn-sm btn-primary"
                                                                title="Add to cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                                <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                                <path d="M17 17h-11v-14h-2" />
                                                                <path d="M6 5l14 1l-1 7h-13" />
                                                            </svg>
                                                        </button>
                                                    <?php else: ?>
                                                        <div class="btn-group">
                                                            <button wire:click="addToShelf(<?php echo e($product->id); ?>)"
                                                                    class="btn btn-icon btn-sm btn-outline-secondary"
                                                                    title="Add to shelf">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                    <path d="M4 4h6v6h-6zm10 0h6v6h-6zm-10 10h6v6h-6zm10 3h6m-3 -3v6" />
                                                                </svg>
                                                            </button>
                                                            <button wire:click="addToCart(<?php echo e($product->id); ?>)"
                                                                    class="btn btn-icon btn-sm btn-primary"
                                                                    title="Add to cart">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                                    <path d="M17 17h-11v-14h-2" />
                                                                    <path d="M6 5l14 1l-1 7h-13" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
                                                    No products found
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
    </div>

    <!-- Location Selection Modal -->
    <?php if($showLocationModal): ?>
        <div class="modal modal-blur fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Location</h5>
                        <button type="button" class="btn-close" wire:click="$set('showLocationModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <p>Select location for <strong><?php echo e(optional($products->find($currentProductId))->name ?? ''); ?></strong></p>
                        <?php $__currentLoopData = (optional($products->find($currentProductId))->productLocations ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productLocation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="form-check mb-2">
                                <input type="radio" class="form-check-input"
                                       wire:model="locationSelections.<?php echo e($currentProductId); ?>"
                                       value="<?php echo e($productLocation->location_id); ?>"
                                       id="loc_<?php echo e($productLocation->location_id); ?>">
                                <label class="form-check-label" for="loc_<?php echo e($productLocation->location_id); ?>">
                                    <strong><?php echo e($productLocation->location->name); ?></strong>
                                    <span class="text-muted">(Stock: <?php echo e(number_format($productLocation->quantity)); ?>)</span>
                                </label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showLocationModal', false)">Cancel</button>
                        <button class="btn btn-primary" wire:click="selectLocation">Confirm</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Payment Modal -->
    <?php if($showPaymentModal): ?>
        <div class="modal modal-blur fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Payment</h5>
                        <button type="button" class="btn-close" wire:click="$set('showPaymentModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Total Amount</label>
                            <input type="text" class="form-control form-control-lg text-center fw-bold"
                                   value="<?php echo e(number_format(Cart::instance('customer' . $activeTab)->subtotalFloat() + $currentCart->sum(fn($item) => ($item->options['tax'] ?? 0) * $item->qty), 2)); ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select wire:model.live="paymentType" class="form-select">
                                <option value="HandCash">Cash</option>
                                <option value="Cheque">Cheque/Mobile Pay</option>
                                <option value="Due">Credit / Due</option>
                            </select>
                        </div>

                        <?php if($paymentType !== 'Due'): ?>
                            <div class="mb-3">
                                <label class="form-label">Amount Received</label>
                                <input type="number" wire:model.live="amountPaid" class="form-control form-control-lg" step="0.01">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Change</label>
                                <input type="text" class="form-control form-control-lg text-success fw-bold" value="<?php echo e(number_format($change, 2)); ?>" readonly>
                            </div>
                        <?php endif; ?>

                        <?php if($paymentType === 'Due'): ?>
                            <div class="mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="date" wire:model="dueDate" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reference</label>
                                <input type="text" wire:model="customerSet" class="form-control">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showPaymentModal', false)">Cancel</button>
                        <button class="btn btn-success" wire:click="processPayment">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                            Confirm Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Custom Product Modal -->
    <div class="modal modal-blur fade" id="addProductModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Custom Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Product Name</label>
                        <input wire:model="customProductName" type="text" class="form-control" placeholder="Enter product name">
                        <?php $__errorArgs = ['customProductName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Quantity</label>
                            <input wire:model="customProductQuantity" type="number" class="form-control" min="1">
                            <?php $__errorArgs = ['customProductQuantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Price</label>
                            <input wire:model="customProductPrice" type="number" class="form-control" step="0.01" min="0">
                            <?php $__errorArgs = ['customProductPrice'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Location</label>
                        <select wire:model="customLocationId" class="form-select">
                            <option value="">Select Location</option>
                            <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($location->id); ?>"><?php echo e($location->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['customLocationId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" wire:click="addCustomProduct">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Customer Modal -->
    <?php if($showCreateCustomerModal): ?>
        <div class="modal modal-blur fade show" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Customer</h5>
                        <button type="button" class="btn-close" wire:click="$set('showCreateCustomerModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required">Customer Name</label>
                            <input wire:model="newCustomerName" type="text" class="form-control" placeholder="Enter customer name">
                            <?php $__errorArgs = ['newCustomerName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone (optional)</label>
                            <input wire:model="newCustomerPhone" type="text" class="form-control" placeholder="Enter phone number">
                            <?php $__errorArgs = ['newCustomerPhone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showCreateCustomerModal', false)">Cancel</button>
                        <button class="btn btn-primary" wire:click="createCustomer">Create Customer</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <style>
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 12px;
            }
            .btn-icon {
                padding: 0.25rem;
            }
            .form-control-sm {
                font-size: 11px;
            }
        }

        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modal-blur {
            backdrop-filter: blur(4px);
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }

        .active-tab {
            font-weight: 700;
            box-shadow: 0 0 0 0.2rem rgba(214, 57, 57, 0.2);
        }

        .active-product-view {
            font-weight: 700;
            box-shadow: 0 0 0 0.2rem rgba(32, 107, 196, 0.16);
        }
    </style>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        // Auto-hide toast after 3 seconds
        Livewire.on('hideToast', () => {
            setTimeout(() => {
                window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('showToast', false);
            }, 3000);
        });

        // Show success modal with receipt
        Livewire.on('showSuccessModal', (data) => {
            const modalHtml = `
                <div class="modal modal-blur fade show" id="successModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-status bg-success"></div>
                            <div class="modal-header">
                                <h5 class="modal-title">✅ Order Completed!</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="document.getElementById('successModal').remove()"></button>
                            </div>
                            <div class="modal-body text-center py-4">
                                <div class="mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="1.5">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                </div>
                                <h4>${data.message}</h4>
                                <div class="mt-4 p-3 bg-light rounded">
                                    <div class="row">
                                        <div class="col-6 text-start">Total:</div>
                                        <div class="col-6 text-end fw-bold">${data.total}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-start">Paid:</div>
                                        <div class="col-6 text-end fw-bold">${data.paid}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-start">Change:</div>
                                        <div class="col-6 text-end fw-bold text-success">${data.change}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 text-start">Payment:</div>
                                        <div class="col-6 text-end">${data.paymentType}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" onclick="document.getElementById('successModal').remove()">
                                    Continue Shopping
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            setTimeout(() => {
                const modal = document.getElementById('successModal');
                if(modal) modal.remove();
            }, 5000);
        });

        Livewire.on('closeAddProductModal', () => {
            const modalElement = document.getElementById('addProductModal');
            if(modalElement) {
                const modal = bootstrap.Modal.getInstance(modalElement);
                if(modal) modal.hide();
                modalElement.classList.remove('show');
                document.body.classList.remove('modal-open');
                document.querySelector('.modal-backdrop')?.remove();
            }
        });
    });

    document.addEventListener('touchstart', function() {}, {passive: true});
</script><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\create-order.blade.php ENDPATH**/ ?>
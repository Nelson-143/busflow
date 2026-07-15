<?php $__env->startSection('title', 'New Delivery Booking'); ?>

<?php $__env->startPush('page-styles'); ?>
<style>
    .tf-blur-modal-backdrop.modal-backdrop.show {
        opacity: 1;
        background: rgba(16, 24, 40, .42);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .tf-soft-modal .modal-content {
        border: 1px solid rgba(255, 255, 255, .55);
        box-shadow: 0 24px 70px rgba(15, 23, 42, .26);
    }

    .tf-plus-btn {
        width: 42px;
        flex: 0 0 42px;
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .tf-rate-panel {
        border: 1px solid #dbe3ef;
        border-radius: 8px;
        background: #fbfcfe;
        overflow: hidden;
    }

    .tf-rate-head,
    .tf-rate-row,
    .tf-rate-total {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) 150px 44px;
        gap: 10px;
        align-items: center;
    }

    .tf-rate-head {
        padding: 10px 12px;
        color: #667085;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        border-bottom: 1px solid #dbe3ef;
    }

    .tf-rate-body {
        padding: 12px;
    }

    .tf-rate-total,
    .tf-rate-summary {
        padding: 12px;
        border-top: 1px solid #dbe3ef;
        background: #fff;
        font-weight: 800;
    }

    .tf-rate-summary {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) 150px 44px;
        gap: 10px;
        align-items: center;
        font-weight: 600;
    }

    .tf-rate-summary + .tf-rate-summary,
    .tf-rate-summary + .tf-rate-total {
        border-top: 0;
        padding-top: 0;
    }

    @media (max-width: 640px) {
        .tf-rate-head { display: none; }
        .tf-rate-row, .tf-rate-summary, .tf-rate-total { grid-template-columns: 1fr; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php ($currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS'); ?>
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">New delivery booking</h2></div></div></div></div>
<div class="page-body">
    <div class="container-xl">
        <?php echo $__env->make('company.dispatcher.partials.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <form method="POST" action="<?php echo e(route('dispatcher.shipments.store')); ?>" class="card">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Customer</label>
                        <div class="input-group">
                            <input type="search" id="customer_search" class="form-control" placeholder="Search customer by name, phone, or email">
                            <button type="button" class="btn btn-primary tf-plus-btn" id="addCustomerButton" aria-label="Add customer">+</button>
                        </div>
                        <select name="customer_id" id="customer_id" class="form-select mt-2">
                            <option value="">Choose customer</option>
                            <option value="__new" id="new_customer_option" <?php if(old('customer_id') === '__new'): echo 'selected'; endif; ?> <?php if(old('customer_id') !== '__new'): ?> hidden <?php endif; ?>><?php echo e(old('new_customer_name') ? 'New: '.old('new_customer_name') : 'New customer'); ?></option>
                            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($customer->id); ?>" data-search="<?php echo e(strtolower($customer->name.' '.$customer->phone.' '.$customer->email)); ?>" <?php if(old('customer_id') === $customer->id): echo 'selected'; endif; ?>><?php echo e($customer->name); ?> · <?php echo e($customer->type === 'company' ? 'Business' : 'Person'); ?> <?php if($customer->phone): ?> · <?php echo e($customer->phone); ?> <?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Delivery speed</label>
                        <select name="priority" class="form-select">
                            <option value="normal" <?php if(old('priority', 'normal') === 'normal'): echo 'selected'; endif; ?>>Normal</option>
                            <option value="urgent" <?php if(old('priority') === 'urgent'): echo 'selected'; endif; ?>>Urgent</option>
                            <option value="express" <?php if(old('priority') === 'express'): echo 'selected'; endif; ?>>Express</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Load type</label>
                        <div class="input-group">
                            <select name="container_type" id="container_type" class="form-select">
                                <?php $__currentLoopData = $loadTypeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php ($isDefaultLoadType = in_array($value, ['', '20ft', '40ft', 'loose_cargo', 'tanker'], true)); ?>
                                    <option value="<?php echo e($isDefaultLoadType ? $value : 'custom:load:'.$value); ?>" data-custom-label="<?php echo e($isDefaultLoadType ? '' : $label); ?>" <?php if(old('custom_container_type') === $label || old('container_type') === ($isDefaultLoadType ? $value : 'custom:load:'.$value)): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <option value="other" <?php if(old('container_type') === 'other'): echo 'selected'; endif; ?>>Add custom load type</option>
                            </select>
                            <button type="button" class="btn btn-primary tf-plus-btn" id="addLoadTypeButton" aria-label="Add load type">+</button>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Saved route</label>
                        <select id="saved_route" class="form-select">
                            <option value="">Choose route or type places below</option>
                            <?php $__currentLoopData = ($routeOptions ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($routeStops = $route['stops'] ?? []); ?>
                                <option value="<?php echo e($loop->index); ?>" data-origin="<?php echo e($route['origin'] ?? ''); ?>" data-destination="<?php echo e($route['destination'] ?? ''); ?>" data-distance="<?php echo e($route['distance_km'] ?? ''); ?>" data-stops="<?php echo e(implode('|', $routeStops)); ?>"><?php echo e($route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? ''))); ?> <?php if($routeStops): ?> · via <?php echo e(implode(', ', $routeStops)); ?> <?php endif; ?> <?php if(!empty($route['distance_km'])): ?> · <?php echo e($route['distance_km']); ?> km <?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div id="route_stops_preview" class="form-hint mt-1"></div>
                    </div>
                    <div class="col-md-6"><label class="form-label">Pickup place</label><input name="origin_location" id="origin_location" class="form-control" value="<?php echo e(old('origin_location')); ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Delivery place</label><input name="destination_location" id="destination_location" class="form-control" value="<?php echo e(old('destination_location')); ?>" required></div>
                    <div class="col-md-4">
                        <label class="form-label">Goods type</label>
                        <div class="input-group">
                            <select name="cargo_type" id="cargo_type" class="form-select" required>
                                <?php $__currentLoopData = $goodsTypeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php ($isDefaultGoodsType = in_array($value, ['general', 'electronics', 'agriculture', 'construction', 'fuel'], true)); ?>
                                    <option value="<?php echo e($isDefaultGoodsType ? $value : 'custom:goods:'.$value); ?>" data-custom-label="<?php echo e($isDefaultGoodsType ? '' : $label); ?>" <?php if(old('custom_cargo_type') === $label || old('cargo_type', 'general') === ($isDefaultGoodsType ? $value : 'custom:goods:'.$value)): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <option value="other" <?php if(old('cargo_type') === 'other'): echo 'selected'; endif; ?>>Add custom goods type</option>
                            </select>
                            <button type="button" class="btn btn-primary tf-plus-btn" id="addGoodsTypeButton" aria-label="Add goods type">+</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cargo measure</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="measurement_quantity" class="form-control" value="<?php echo e(old('measurement_quantity', old('weight_kg'))); ?>">
                            <select name="measurement_unit" class="form-select" style="max-width: 120px">
                                <?php $__currentLoopData = ['kg' => 'kg', 'tons' => 'tons', 'liters' => 'liters', 'cbm' => 'CBM', 'pallets' => 'pallets', 'pieces' => 'pieces']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>" <?php if(old('measurement_unit', 'kg') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-hint">Use kg, tons, liters, CBM, pallets, or pieces depending on the goods.</div>
                    </div>
                    <div class="col-md-4"><label class="form-label">Weight equivalent (kg)</label><input type="number" step="0.01" name="weight_kg" id="weight_kg" class="form-control" value="<?php echo e(old('weight_kg')); ?>"><div class="form-hint" id="conversion_hint">Optional for liters/pieces. Tons auto-convert when left empty.</div></div>
                    <div class="col-md-4"><label class="form-label">Volume (CBM)</label><input type="number" step="0.01" name="volume_cbm" id="volume_cbm" class="form-control" value="<?php echo e(old('volume_cbm')); ?>"></div>
                    <div class="col-md-6"><label class="form-label">Pickup date</label><input type="date" name="requested_pickup_date" class="form-control" value="<?php echo e(old('requested_pickup_date')); ?>"></div>
                    <div class="col-md-6"><label class="form-label">Expected delivery date</label><input type="date" name="requested_delivery_date" class="form-control" value="<?php echo e(old('requested_delivery_date')); ?>"></div>

                    <div class="col-12">
                        <div class="card border shadow-none mt-2">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Rates and quotation</h3>
                                    <div class="card-subtitle">Add the transport fee and any other charges while creating the pending booking.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tf-rate-panel">
                                    <div class="tf-rate-head"><div>Charge</div><div>Amount</div><div></div></div>
                                    <div class="tf-rate-body vstack gap-2" id="quote-charges">
                                        <div class="tf-rate-row">
                                            <input class="form-control" value="Transportation rate" disabled>
                                            <input type="number" step="0.01" min="0" name="transport_rate" class="form-control quote-money" value="<?php echo e(old('transport_rate')); ?>" placeholder="0.00">
                                            <span></span>
                                        </div>
                                        <?php ($chargeRows = old('charges', [['label' => '', 'amount' => '']])); ?>
                                        <?php $__currentLoopData = $chargeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="tf-rate-row quote-charge-row">
                                                <input name="charges[<?php echo e($index); ?>][label]" class="form-control" placeholder="Handling, storage, insurance..." value="<?php echo e($charge['label'] ?? ''); ?>">
                                                <input type="number" step="0.01" min="0" name="charges[<?php echo e($index); ?>][amount]" class="form-control quote-money" placeholder="0.00" value="<?php echo e($charge['amount'] ?? ''); ?>">
                                                <button type="button" class="btn btn-icon quote-charge-remove" aria-label="Remove">x</button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <div class="tf-rate-summary">
                                        <div>Subtotal</div>
                                        <div><?php echo e($currency); ?> <span id="quote-subtotal">0.00</span></div>
                                        <span></span>
                                    </div>
                                    <div class="tf-rate-summary">
                                        <div>Tax</div>
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="quote-tax-rate" class="form-control quote-tax" value="<?php echo e(old('tax_rate', $defaultTaxRate ?? 0)); ?>">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <span></span>
                                    </div>
                                    <div class="tf-rate-total">
                                        <div>Total quotation/proforma amount</div>
                                        <div><?php echo e($currency); ?> <span id="quote-total">0.00</span></div>
                                        <input type="hidden" name="quoted_amount" id="quoted_amount" value="<?php echo e(old('quoted_amount', 0)); ?>">
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-between align-items-center">
                                    <button type="button" class="btn" id="add-quote-charge">Add charge</button>
                                    <div class="text-secondary">The booking remains pending until it is accepted.</div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-4"><label class="form-label">Quotation valid until</label><input type="date" name="quote_expires_at" class="form-control" value="<?php echo e(old('quote_expires_at')); ?>"></div>
                                    <div class="col-md-8"><label class="form-label">Quotation notes</label><input name="quote_notes" class="form-control" value="<?php echo e(old('quote_notes')); ?>" placeholder="Payment terms, loading condition, or customer agreement note"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="accordion" id="bookingDetailsAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="bookingDetailsHeading">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bookingDetailsCollapse" aria-expanded="false" aria-controls="bookingDetailsCollapse">
                                        Additional cargo details
                                    </button>
                                </h2>
                                <div id="bookingDetailsCollapse" class="accordion-collapse collapse" aria-labelledby="bookingDetailsHeading" data-bs-parent="#bookingDetailsAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-12"><label class="form-label">Goods description</label><textarea name="cargo_description" class="form-control" rows="2"><?php echo e(old('cargo_description')); ?></textarea></div>
                                            <div class="col-12"><label class="form-label">Notes for dispatcher</label><textarea name="notes" class="form-control" rows="2"><?php echo e(old('notes')); ?></textarea></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal modal-blur fade tf-soft-modal" id="newCustomerModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title">Add customer</h5>
                                <div class="text-secondary small">Create this customer while making the booking.</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12"><label class="form-label">Customer name</label><input name="new_customer_name" id="new_customer_name" class="form-control" value="<?php echo e(old('new_customer_name')); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Customer type</label><select name="new_customer_type" class="form-select"><option value="company" <?php if(old('new_customer_type', 'company') === 'company'): echo 'selected'; endif; ?>>Business</option><option value="individual" <?php if(old('new_customer_type') === 'individual'): echo 'selected'; endif; ?>>Person</option></select></div>
                                <div class="col-md-6"><label class="form-label">Phone</label><input name="new_customer_phone" class="form-control" value="<?php echo e(old('new_customer_phone')); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="new_customer_email" class="form-control" value="<?php echo e(old('new_customer_email')); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Tax ID / TIN</label><input name="new_customer_tax_id" class="form-control" value="<?php echo e(old('new_customer_tax_id')); ?>"></div>
                                <div class="col-12"><label class="form-label">Address</label><textarea name="new_customer_address" rows="2" class="form-control"><?php echo e(old('new_customer_address')); ?></textarea></div>
                                <div class="col-12">
                                    <label class="form-check form-switch mb-0">
                                        <input type="checkbox" name="new_customer_portal_access" value="1" class="form-check-input" <?php if(old('new_customer_portal_access')): echo 'checked'; endif; ?>>
                                        <span class="form-check-label">Allow customer portal access</span>
                                    </label>
                                    <div class="form-hint">Use when this B2B customer should later view quotes, shipments, and invoices from their portal.</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn" id="cancelNewCustomer" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="useNewCustomer">Use this customer</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal modal-blur fade tf-soft-modal" id="customCargoModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Add goods type</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                        <div class="modal-body"><label class="form-label">Goods name</label><input name="custom_cargo_type" id="custom_cargo_type" class="form-control" value="<?php echo e(old('custom_cargo_type')); ?>"></div>
                        <div class="modal-footer"><button type="button" class="btn" id="cancelCustomCargo" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                    </div>
                </div>
            </div>
            <div class="modal modal-blur fade tf-soft-modal" id="customLoadModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Add load type</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                        <div class="modal-body"><label class="form-label">Load type name</label><input name="custom_container_type" id="custom_container_type" class="form-control" value="<?php echo e(old('custom_container_type')); ?>"></div>
                        <div class="modal-footer"><button type="button" class="btn" id="cancelCustomLoad" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2"><a href="<?php echo e(route('dispatcher.shipments.index')); ?>" class="btn">Back</a><button class="btn btn-primary">Create booking</button></div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-scripts'); ?>
<template id="quote-charge-template">
    <div class="tf-rate-row quote-charge-row">
        <input data-field="label" class="form-control" placeholder="Handling, storage, insurance...">
        <input data-field="amount" type="number" step="0.01" min="0" class="form-control quote-money" placeholder="0.00">
        <button type="button" class="btn btn-icon quote-charge-remove" aria-label="Remove">x</button>
    </div>
</template>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const customerSelect = document.getElementById('customer_id');
    const customerSearch = document.getElementById('customer_search');
    const addCustomerButton = document.getElementById('addCustomerButton');
    const newCustomerOption = document.getElementById('new_customer_option');
    const newCustomerModalElement = document.getElementById('newCustomerModal');
    const newCustomerName = document.getElementById('new_customer_name');
    const useNewCustomer = document.getElementById('useNewCustomer');
    const cancelNewCustomer = document.getElementById('cancelNewCustomer');
    const cargoSelect = document.getElementById('cargo_type');
    const customCargoInput = document.getElementById('custom_cargo_type');
    const customCargoModalElement = document.getElementById('customCargoModal');
    const cancelCustomCargo = document.getElementById('cancelCustomCargo');
    const addGoodsTypeButton = document.getElementById('addGoodsTypeButton');
    const containerSelect = document.getElementById('container_type');
    const customLoadInput = document.getElementById('custom_container_type');
    const customLoadModalElement = document.getElementById('customLoadModal');
    const cancelCustomLoad = document.getElementById('cancelCustomLoad');
    const addLoadTypeButton = document.getElementById('addLoadTypeButton');
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');
    const measureQuantityInput = document.querySelector('input[name="measurement_quantity"]');
    const measureUnitInput = document.querySelector('select[name="measurement_unit"]');
    const weightInput = document.getElementById('weight_kg');
    const volumeInput = document.getElementById('volume_cbm');
    const conversionHint = document.getElementById('conversion_hint');
    const chargeList = document.getElementById('quote-charges');
    const addChargeButton = document.getElementById('add-quote-charge');
    const chargeTemplate = document.getElementById('quote-charge-template');
    const totalInput = document.getElementById('quoted_amount');
    const subtotalText = document.getElementById('quote-subtotal');
    const totalText = document.getElementById('quote-total');
    const taxInput = document.getElementById('quote-tax-rate');
    const newCustomerModal = newCustomerModalElement ? new bootstrap.Modal(newCustomerModalElement) : null;
    const customCargoModal = customCargoModalElement ? new bootstrap.Modal(customCargoModalElement) : null;
    const customLoadModal = customLoadModalElement ? new bootstrap.Modal(customLoadModalElement) : null;

    const blurBackdrop = () => {
        document.querySelector('.modal-backdrop')?.classList.add('tf-blur-modal-backdrop');
    };

    customerSearch?.addEventListener('input', () => {
        const term = customerSearch.value.trim().toLowerCase();
        let firstVisible = null;

        customerSelect.querySelectorAll('option').forEach((option) => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const visible = !term || (option.dataset.search || option.textContent.toLowerCase()).includes(term);
            option.hidden = !visible;
            if (visible && !firstVisible) {
                firstVisible = option;
            }
        });

        if (firstVisible && customerSelect.value && customerSelect.selectedOptions[0]?.hidden) {
            customerSelect.value = '';
        }
    });

    const syncNewCustomerOption = () => {
        const name = newCustomerName?.value.trim();

        if (!name || !newCustomerOption) {
            newCustomerName?.classList.add('is-invalid');
            newCustomerName?.focus();
            return false;
        }

        newCustomerName.classList.remove('is-invalid');
        newCustomerOption.textContent = `New: ${name}`;
        newCustomerOption.hidden = false;
        customerSelect.value = '__new';

        if (customerSearch) {
            customerSearch.value = '';
        }

        return true;
    };

    addCustomerButton?.addEventListener('click', () => {
        customerSelect.value = '';
        newCustomerModal?.show();
    });

    newCustomerModalElement?.addEventListener('shown.bs.modal', () => {
        newCustomerName?.focus();
        blurBackdrop();
    });

    cancelNewCustomer?.addEventListener('click', () => {
        if (!newCustomerName?.value.trim()) {
            customerSelect.value = '';
        }
    });

    useNewCustomer?.addEventListener('click', () => {
        if (syncNewCustomerOption()) {
            newCustomerModal?.hide();
        }
    });

    newCustomerName?.addEventListener('input', () => {
        newCustomerName.classList.remove('is-invalid');
    });

    cargoSelect.addEventListener('change', () => {
        const selected = cargoSelect.selectedOptions[0];
        if (selected?.dataset.customLabel && customCargoInput) {
            customCargoInput.value = selected.dataset.customLabel;
        }

        if (cargoSelect.value === 'other' && !selected?.dataset.customLabel) {
            customCargoModal?.show();
        }
    });

    addGoodsTypeButton?.addEventListener('click', () => {
        cargoSelect.value = 'other';
        customCargoInput.value = '';
        customCargoModal?.show();
    });

    containerSelect.addEventListener('change', () => {
        const selected = containerSelect.selectedOptions[0];
        if (selected?.dataset.customLabel && customLoadInput) {
            customLoadInput.value = selected.dataset.customLabel;
        }

        if (containerSelect.value === 'other' && !selected?.dataset.customLabel) {
            customLoadModal?.show();
        }
    });

    addLoadTypeButton?.addEventListener('click', () => {
        containerSelect.value = 'other';
        customLoadInput.value = '';
        customLoadModal?.show();
    });

    customCargoModalElement?.addEventListener('shown.bs.modal', () => {
        customCargoInput?.focus();
        blurBackdrop();
    });

    customLoadModalElement?.addEventListener('shown.bs.modal', () => {
        customLoadInput?.focus();
        blurBackdrop();
    });

    cancelCustomCargo?.addEventListener('click', () => {
        if (!customCargoInput?.value.trim()) {
            cargoSelect.value = 'general';
        }
    });

    cancelCustomLoad?.addEventListener('click', () => {
        if (!customLoadInput?.value.trim()) {
            containerSelect.value = '';
        }
    });

    routeSelect?.addEventListener('change', () => {
        const option = routeSelect.selectedOptions[0];

        if (!option?.dataset.origin) {
            if (stopsPreview) {
                stopsPreview.textContent = '';
            }
            return;
        }

        pickupInput.value = option.dataset.origin || '';
        deliveryInput.value = option.dataset.destination || '';

        const stops = (option.dataset.stops || '').split('|').filter(Boolean);
        if (stopsPreview) {
            stopsPreview.textContent = stops.length ? `Route stops: ${stops.join(' -> ')}` : 'Direct route with no saved intermediate stops.';
        }
    });

    const refreshMeasurementConversion = () => {
        const quantity = Number.parseFloat(measureQuantityInput?.value || '0') || 0;
        const unit = measureUnitInput?.value || 'kg';

        if (!quantity) {
            conversionHint.textContent = 'Optional for liters/pieces. Tons auto-convert when left empty.';
            return;
        }

        if (unit === 'kg') {
            weightInput.value = quantity.toFixed(2);
            conversionHint.textContent = 'Realtime conversion: kg copied to weight equivalent.';
            return;
        }

        if (unit === 'tons') {
            weightInput.value = (quantity * 1000).toFixed(2);
            conversionHint.textContent = 'Realtime conversion: 1 ton = 1,000 kg.';
            return;
        }

        if (unit === 'liters') {
            volumeInput.value = (quantity / 1000).toFixed(3);
            conversionHint.textContent = 'Realtime conversion: 1,000 liters = 1 CBM. Weight depends on cargo density.';
            return;
        }

        if (unit === 'cbm') {
            volumeInput.value = quantity.toFixed(2);
            conversionHint.textContent = 'Realtime conversion: CBM copied to volume.';
            return;
        }

        conversionHint.textContent = 'No automatic weight conversion for this unit.';
    };

    measureQuantityInput?.addEventListener('input', refreshMeasurementConversion);
    measureUnitInput?.addEventListener('change', refreshMeasurementConversion);

    const refreshChargeNames = () => {
        chargeList?.querySelectorAll('.quote-charge-row').forEach((row, index) => {
            row.querySelector('[data-field="label"], input[name$="[label]"]')?.setAttribute('name', `charges[${index}][label]`);
            row.querySelector('[data-field="amount"], input[name$="[amount]"]')?.setAttribute('name', `charges[${index}][amount]`);
        });
    };

    const refreshQuoteTotal = () => {
        let subtotal = 0;
        document.querySelectorAll('.quote-money').forEach(input => {
            subtotal += Number.parseFloat(input.value || '0') || 0;
        });
        const taxRate = Number.parseFloat(taxInput?.value || '0') || 0;
        const tax = subtotal * (taxRate / 100);
        const total = subtotal + tax;

        if (totalInput) {
            totalInput.value = total.toFixed(2);
        }

        if (subtotalText) {
            subtotalText.textContent = subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        if (totalText) {
            totalText.textContent = total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    };

    addChargeButton?.addEventListener('click', () => {
        const clone = chargeTemplate.content.firstElementChild.cloneNode(true);
        chargeList.appendChild(clone);
        refreshChargeNames();
        refreshQuoteTotal();
    });

    chargeList?.addEventListener('click', event => {
        if (!event.target.closest('.quote-charge-remove')) {
            return;
        }

        event.target.closest('.quote-charge-row')?.remove();
        refreshChargeNames();
        refreshQuoteTotal();
    });

    document.addEventListener('input', event => {
        if (event.target.classList.contains('quote-money') || event.target.classList.contains('quote-tax')) {
            refreshQuoteTotal();
        }
    });

    if (customerSelect.value === '__new' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        newCustomerModal?.show();
    }

    if (cargoSelect.value === 'other' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        customCargoModal?.show();
    }

    if (containerSelect.value === 'other' && <?php echo json_encode($errors->any(), 15, 512) ?>) {
        customLoadModal?.show();
    }

    if (cargoSelect.selectedOptions[0]?.dataset.customLabel && customCargoInput) {
        customCargoInput.value = cargoSelect.selectedOptions[0].dataset.customLabel;
    }

    if (containerSelect.selectedOptions[0]?.dataset.customLabel && customLoadInput) {
        customLoadInput.value = containerSelect.selectedOptions[0].dataset.customLabel;
    }

    refreshChargeNames();
    refreshQuoteTotal();
    refreshMeasurementConversion();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\dispatcher\shipments\create.blade.php ENDPATH**/ ?>
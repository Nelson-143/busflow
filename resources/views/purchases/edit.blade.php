@extends('layouts.tabler')
@section('title', 'Edit Purchase')

@section('content')
<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 12l5 5l10 -10"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="alert-title">Success!</h4>
                        <div class="text-secondary">{{ session('success') }}</div>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 8v4m0 4h.01"></path>
                            <circle cx="12" cy="12" r="10"></circle>
                        </svg>
                    </div>
                    <div>
                        <h4 class="alert-title">Error!</h4>
                        <div class="text-secondary">{{ session('error') }}</div>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        {{ __('Edit Purchase') }}
                    </h3>
                </div>

                <div class="card-actions btn-actions">
                    <a href="{{ route('purchases.index') }}" class="btn-action" title="Back to Purchases">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M18 6l-12 12"></path>
                            <path d="M6 6l12 12"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Start Form -->
            <form action="{{ route('purchases.update', $purchase->uuid) }}" method="POST" id="purchaseForm">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Supplier Name') }}</label>
                            <select class="form-select @error('supplier_id') is-invalid @enderror" name="supplier_id" id="supplier_id" required>
                                <option value="">{{ __('Select Supplier') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        data-email="{{ $supplier->email }}"
                                        data-phone="{{ $supplier->phone }}"
                                        data-address="{{ $supplier->address }}"
                                        {{ $supplier->id == $purchase->supplier_id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Supplier Email') }}</label>
                            <input type="email" class="form-control" id="supplier_email" name="supplier_email" readonly
                                value="{{ $purchase->supplier->email ?? '' }}">
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Supplier Phone') }}</label>
                            <input type="text" class="form-control" id="supplier_phone" name="supplier_phone" readonly
                                value="{{ $purchase->supplier->phone ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Supplier Address') }}</label>
                            <input type="text" class="form-control" id="supplier_address" name="supplier_address" readonly
                                value="{{ $purchase->supplier->address ?? '' }}">
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Purchase No') }}</label>
                            <input type="text" class="form-control" name="purchase_no" readonly
                                value="{{ $purchase->purchase_no }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Purchase Date') }}</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                name="date" value="{{ old('date', $purchase->date) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Tax Rate') }} (%)</label>
                            <input type="number" class="form-control @error('tax_rate') is-invalid @enderror"
                                name="tax_rate" id="tax_rate" step="0.01" min="0"
                                value="{{ old('tax_rate', $purchase->tax_rate ?? 0) }}" required>
                            @error('tax_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Updated By') }}</label>
                            <input type="text" class="form-control" readonly
                                value="{{ $purchase->updatedBy->name ?? $purchase->user->name ?? '-' }}">
                        </div>
                    </div>

                    <!-- Products Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h4 class="mb-3">{{ __('Products') }}</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="productsTable">
                                    <thead>
                                        <tr>
                                            <th width="35%">{{ __('Product') }}</th>
                                            <th width="20%">{{ __('Quantity') }}</th>
                                            <th width="20%">{{ __('Unit Cost') }}</th>
                                            <th width="20%">{{ __('Subtotal') }}</th>
                                            <th width="5%">{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productsBody">
                                        @foreach($purchase->details as $index => $detail)
                                        <tr id="product_{{ $index }}">
                                            <td>
                                                <select name="products[{{ $index }}][id]" class="form-select product-select" required data-index="{{ $index }}">
                                                    <option value="">{{ __('Select Product') }}</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}"
                                                            data-buying-price="{{ $product->buying_price }}"
                                                            data-name="{{ $product->name }}"
                                                            {{ $product->id == $detail->product_id ? 'selected' : '' }}>
                                                            {{ $product->name }} ({{ $product->code ?? 'N/A' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="products[{{ $index }}][quantity]"
                                                    class="form-control quantity" required min="1" step="1"
                                                    value="{{ $detail->quantity }}" data-index="{{ $index }}">
                                            </td>
                                            <td>
                                                <input type="number" name="products[{{ $index }}][unitcost]"
                                                    class="form-control unitcost" required min="0" step="0.01"
                                                    value="{{ $detail->unitcost }}" data-index="{{ $index }}">
                                            </td>
                                            <td>
                                                <span class="subtotal-amount">{{ number_format($detail->quantity * $detail->unitcost, 2) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-product"
                                                    style="{{ $loop->first ? 'display: none;' : '' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M4 7l16 0"></path>
                                                        <path d="M10 11l0 6"></path>
                                                        <path d="M14 11l0 6"></path>
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>{{ __('Subtotal') }}:</strong></td>
                                            <td colspan="2"><strong id="subtotal">0.00</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>{{ __('Tax') }} (<span id="taxRateDisplay">0</span>%):</strong></td>
                                            <td colspan="2"><strong id="taxAmount">0.00</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>{{ __('Total') }}:</strong></td>
                                            <td colspan="2"><strong id="totalAmount">0.00</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="mt-3">
                                <button type="button" id="addProduct" class="btn btn-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M12 5l0 14"></path>
                                        <path d="M5 12l14 0"></path>
                                    </svg>
                                    {{ __('Add Another Product') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 12l5 5l10 -10"></path>
                        </svg>
                        {{ __('Update Purchase') }}
                    </button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                        {{ __('Cancel') }}
                    </a>
                </div>
            </form>
            <!-- End Form -->
        </div>
    </div>
</div>

<script>
    // Products data from eager loaded controller
    const products = @json($products);
    let productCount = {{ count($purchase->details) }};

    // Calculate totals function
    function calculateTotals() {
        let subtotal = 0;

        document.querySelectorAll('#productsBody tr').forEach((row) => {
            const quantity = parseFloat(row.querySelector('.quantity')?.value) || 0;
            const unitcost = parseFloat(row.querySelector('.unitcost')?.value) || 0;
            const subtotalAmount = quantity * unitcost;

            const subtotalSpan = row.querySelector('.subtotal-amount');
            if (subtotalSpan) {
                subtotalSpan.textContent = subtotalAmount.toFixed(2);
            }

            subtotal += subtotalAmount;
        });

        document.getElementById('subtotal').textContent = subtotal.toFixed(2);

        const taxRate = parseFloat(document.getElementById('tax_rate')?.value) || 0;
        const taxAmount = subtotal * (taxRate / 100);
        const total = subtotal + taxAmount;

        document.getElementById('taxRateDisplay').textContent = taxRate;
        document.getElementById('taxAmount').textContent = taxAmount.toFixed(2);
        document.getElementById('totalAmount').textContent = total.toFixed(2);
    }

    // Update supplier details without AJAX (using data attributes)
    document.getElementById('supplier_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const email = selectedOption.getAttribute('data-email') || '';
        const phone = selectedOption.getAttribute('data-phone') || '';
        const address = selectedOption.getAttribute('data-address') || '';

        document.getElementById('supplier_email').value = email;
        document.getElementById('supplier_phone').value = phone;
        document.getElementById('supplier_address').value = address;
    });

    // Add event listeners to product row
    function addEventListeners(row) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity');
        const unitCostInput = row.querySelector('.unitcost');

        if (productSelect) {
            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const buyingPrice = selectedOption.getAttribute('data-buying-price');
                if (buyingPrice && unitCostInput) {
                    unitCostInput.value = parseFloat(buyingPrice).toFixed(2);
                    calculateTotals();
                }
            });
        }

        if (quantityInput) {
            quantityInput.addEventListener('input', calculateTotals);
        }

        if (unitCostInput) {
            unitCostInput.addEventListener('input', calculateTotals);
        }

        const removeBtn = row.querySelector('.remove-product');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                if (document.querySelectorAll('#productsBody tr').length > 1) {
                    row.remove();
                    calculateTotals();
                }
            });
        }
    }

    // Create new product row
    function createProductRow(index) {
        let optionsHtml = '<option value="">{{ __('Select Product') }}</option>';

        products.forEach(product => {
            optionsHtml += `<option value="${product.id}" data-buying-price="${product.buying_price}" data-name="${product.name}">
                                ${product.name} (${product.code || 'N/A'})
                            </option>`;
        });

        const newRow = document.createElement('tr');
        newRow.id = `product_${index}`;
        newRow.innerHTML = `
            <td>
                <select name="products[${index}][id]" class="form-select product-select" required data-index="${index}">
                    ${optionsHtml}
                </select>
            </td>
            <td>
                <input type="number" name="products[${index}][quantity]" class="form-control quantity" required min="1" step="1" data-index="${index}">
            </td>
            <td>
                <input type="number" name="products[${index}][unitcost]" class="form-control unitcost" required min="0" step="0.01" data-index="${index}">
            </td>
            <td>
                <span class="subtotal-amount">0.00</span>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-product">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 7l16 0"></path>
                        <path d="M10 11l0 6"></path>
                        <path d="M14 11l0 6"></path>
                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                    </svg>
                </button>
            </td>
        `;

        return newRow;
    }

    // Add product button handler
    document.getElementById('addProduct')?.addEventListener('click', function() {
        const newRow = createProductRow(productCount);
        document.getElementById('productsBody').appendChild(newRow);
        addEventListeners(newRow);
        productCount++;

        const rows = document.querySelectorAll('#productsBody tr');
        rows.forEach((row) => {
            const removeBtn = row.querySelector('.remove-product');
            if (removeBtn) {
                removeBtn.style.display = rows.length > 1 ? 'inline-block' : 'none';
            }
        });

        calculateTotals();
    });

    // Tax rate change handler
    document.getElementById('tax_rate')?.addEventListener('input', calculateTotals);

    // Initialize event listeners for existing rows
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('#productsBody tr');
        rows.forEach(row => {
            addEventListeners(row);
        });

        calculateTotals();

        // Set initial supplier details from selected option
        const supplierSelect = document.getElementById('supplier_id');
        if (supplierSelect) {
            const selectedOption = supplierSelect.options[supplierSelect.selectedIndex];
            if (selectedOption) {
                document.getElementById('supplier_email').value = selectedOption.getAttribute('data-email') || '';
                document.getElementById('supplier_phone').value = selectedOption.getAttribute('data-phone') || '';
                document.getElementById('supplier_address').value = selectedOption.getAttribute('data-address') || '';
            }
        }
    });

    // Form validation
    document.getElementById('purchaseForm')?.addEventListener('submit', function(event) {
        let hasErrors = false;
        let errorMessages = [];

        const productRows = document.querySelectorAll('#productsBody tr');
        let hasProducts = false;

        productRows.forEach((row, index) => {
            const productSelect = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity')?.value;
            const unitcost = row.querySelector('.unitcost')?.value;

            if (productSelect && productSelect.value) {
                hasProducts = true;

                if (!quantity || quantity < 1) {
                    hasErrors = true;
                    errorMessages.push(`Product ${index + 1}: Please enter a valid quantity.`);
                }
                if (!unitcost || unitcost < 0) {
                    hasErrors = true;
                    errorMessages.push(`Product ${index + 1}: Please enter a valid unit cost.`);
                }
            }
        });

        if (!hasProducts) {
            hasErrors = true;
            errorMessages.push('Please add at least one product.');
        }

        const supplierId = document.querySelector('select[name="supplier_id"]')?.value;
        if (!supplierId) {
            hasErrors = true;
            errorMessages.push('Please select a supplier.');
        }

        if (hasErrors) {
            event.preventDefault();
            let errorHtml = '<div class="alert alert-danger"><strong>Errors:</strong><ul>';
            errorMessages.forEach(msg => {
                errorHtml += `<li>${msg}</li>`;
            });
            errorHtml += '</ul></div>';

            let errorDiv = document.querySelector('#errorMessages');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = 'errorMessages';
                document.querySelector('#purchaseForm .card-body').prepend(errorDiv);
            }
            errorDiv.innerHTML = errorHtml;
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
</script>

<style>
    .subtotal-amount {
        display: inline-block;
        padding: 0.5rem;
        font-weight: bold;
        color: #1e88e5;
    }
    #productsTable tfoot {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    #productsTable tfoot td {
        padding: 10px;
    }
    .btn-action {
        color: #6c757d;
    }
    .btn-action:hover {
        color: #495057;
    }
    .form-label.required:after {
        content: " *";
        color: red;
    }
</style>
@endsection

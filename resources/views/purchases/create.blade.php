@extends('layouts.tabler')

@section('title', 'Create Purchase')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <x-alert />
        <div class="row row-cards">
            <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Create Purchase') }}</h3>
                                <div class="card-actions btn-actions">
                                    <a href="{{ route('purchases.index') }}" class="btn-action">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M18 6l-12 12"></path>
                                            <path d="M6 6l12 12"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-4">
                                        <label for="date" class="form-label required">{{ __('Purchase Date') }}</label>
                                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') ?? now()->format('Y-m-d') }}" required>
                                        @error('date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="supplier_id" class="form-label required">{{ __('Supplier') }}</label>
                                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                            <option value="">{{ __('Select Supplier') }}</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('supplier_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="reference" class="form-label">{{ __('Reference') }}</label>
                                        <input type="text" name="reference" class="form-control @error('reference') is-invalid @enderror" value="{{ old('reference') }}">
                                        @error('reference')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row gx-3 mb-3">
                                    <div class="col-md-12">
                                        <label for="tax_rate" class="form-label required">{{ __('Tax Rate') }}(%)</label>
                                        <input type="number" name="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror" required min="0" step="0.01" value="{{ old('tax_rate', 0) }}">
                                        @error('tax_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="productsTable">
                                        <thead>
                                            <tr>
                                                <th width="40%">{{ __('Product') }}</th>
                                                <th width="20%">{{ __('Quantity') }}</th>
                                                <th width="20%">{{ __('Unit Cost') }}</th>
                                                <th width="15%">{{ __('Subtotal') }}</th>
                                                <th width="5%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody id="productsBody">
                                            <tr id="product_0">
                                                <td>
                                                    <select name="products[0][id]" class="form-select product-select" required data-index="0">
                                                        <option value="">{{ __('Select Product') }}</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}"
                                                                    data-buying-price="{{ $product->buying_price }}"
                                                                    data-name="{{ $product->name }}">
                                                                {{ $product->name }} ({{ $product->code ?? 'N/A' }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="products[0][quantity]" class="form-control quantity" required min="1" step="1" data-index="0">
                                                </td>
                                                <td>
                                                    <input type="number" name="products[0][unitcost]" class="form-control unitcost" required min="0" step="0.01" readonly data-index="0">
                                                </td>
                                                <td>
                                                    <span class="subtotal-amount">0.00</span>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-product" style="display: none;">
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
                            </div>
                            <div class="card-footer text-end">
                                <button type="button" id="addProduct" class="btn btn-secondary me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M12 5l0 14"></path>
                                        <path d="M5 12l14 0"></path>
                                    </svg>
                                    {{ __('Add Another Product') }}
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M5 12l5 5l10 -10"></path>
                                    </svg>
                                    {{ __('Create Purchase') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Products data already loaded from controller (eager loaded)
    const products = @json($products);
    let productCount = 1;

    // Calculate totals function
    function calculateTotals() {
        let subtotal = 0;

        document.querySelectorAll('#productsBody tr').forEach((row, index) => {
            const quantity = parseFloat(row.querySelector('.quantity')?.value) || 0;
            const unitcost = parseFloat(row.querySelector('.unitcost')?.value) || 0;
            const subtotalAmount = quantity * unitcost;

            // Update subtotal display
            const subtotalSpan = row.querySelector('.subtotal-amount');
            if (subtotalSpan) {
                subtotalSpan.textContent = subtotalAmount.toFixed(2);
            }

            subtotal += subtotalAmount;
        });

        // Update subtotal display
        document.getElementById('subtotal').textContent = subtotal.toFixed(2);

        // Calculate tax
        const taxRate = parseFloat(document.querySelector('input[name="tax_rate"]')?.value) || 0;
        const taxAmount = subtotal * (taxRate / 100);
        const total = subtotal + taxAmount;

        // Update displays
        document.getElementById('taxRateDisplay').textContent = taxRate;
        document.getElementById('taxAmount').textContent = taxAmount.toFixed(2);
        document.getElementById('totalAmount').textContent = total.toFixed(2);
    }

    // Update unit cost when product is selected
    function updateUnitCost(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const buyingPrice = selectedOption.getAttribute('data-buying-price');
        const row = selectElement.closest('tr');
        const unitCostInput = row.querySelector('.unitcost');

        if (buyingPrice && unitCostInput) {
            unitCostInput.value = parseFloat(buyingPrice).toFixed(2);
            unitCostInput.removeAttribute('readonly');
        } else {
            unitCostInput.value = '';
        }

        // Trigger quantity change to update subtotal
        const quantityInput = row.querySelector('.quantity');
        if (quantityInput) {
            calculateTotals();
        }
    }

    // Add event listeners to inputs
    function addEventListeners(row) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity');
        const unitCostInput = row.querySelector('.unitcost');

        if (productSelect) {
            productSelect.addEventListener('change', function() {
                updateUnitCost(this);
            });
        }

        if (quantityInput) {
            quantityInput.addEventListener('input', calculateTotals);
        }

        if (unitCostInput) {
            unitCostInput.addEventListener('input', calculateTotals);
        }

        // Add remove button functionality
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
                <input type="number" name="products[${index}][unitcost]" class="form-control unitcost" required min="0" step="0.01" readonly data-index="${index}">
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

    // Add product button click handler
    document.getElementById('addProduct').addEventListener('click', function() {
        const newRow = createProductRow(productCount);
        document.getElementById('productsBody').appendChild(newRow);
        addEventListeners(newRow);
        productCount++;

        // Show remove buttons for all rows except first when there's more than one
        const rows = document.querySelectorAll('#productsBody tr');
        rows.forEach((row, idx) => {
            const removeBtn = row.querySelector('.remove-product');
            if (removeBtn) {
                removeBtn.style.display = rows.length > 1 ? 'inline-block' : 'none';
            }
        });
    });

    // Tax rate change handler
    document.querySelector('input[name="tax_rate"]').addEventListener('input', calculateTotals);

    // Initialize event listeners for first row
    document.addEventListener('DOMContentLoaded', function() {
        const firstRow = document.querySelector('#product_0');
        if (firstRow) {
            addEventListeners(firstRow);
            const removeBtn = firstRow.querySelector('.remove-product');
            if (removeBtn) {
                removeBtn.style.display = 'none';
            }
        }
        calculateTotals();
    });

    // Form validation
    document.getElementById('purchaseForm').addEventListener('submit', function(event) {
        let hasErrors = false;
        let errorMessages = [];

        // Check if at least one product is selected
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

        const purchaseDate = document.querySelector('input[name="date"]')?.value;
        if (!purchaseDate) {
            hasErrors = true;
            errorMessages.push('Please select a purchase date.');
        }

        if (hasErrors) {
            event.preventDefault();
            let errorHtml = '<div class="alert alert-danger"><strong>Errors:</strong><ul>';
            errorMessages.forEach(msg => {
                errorHtml += `<li>${msg}</li>`;
            });
            errorHtml += '</ul></div>';

            // Show errors at top of form
            let errorDiv = document.querySelector('#errorMessages');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = 'errorMessages';
                document.querySelector('#purchaseForm .card-body').prepend(errorDiv);
            }
            errorDiv.innerHTML = errorHtml;
            errorDiv.style.display = 'block';

            // Scroll to error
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
</style>
@endsection

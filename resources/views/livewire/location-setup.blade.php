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

        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <div>{{ session('success') }}</div>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
        @endif

        @php
            $hasUnsavedLocations = collect($locations)->contains(fn ($location) => empty($location['id']));
        @endphp

        @if($hasUnsavedLocations)
            <div class="alert alert-info" role="alert">
                Save the new location names before adjusting product quantities for them.
            </div>
        @endif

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
                                @foreach($locations as $index => $location)
                                    <tr wire:key="location-row-{{ $location['key'] }}">
                                        <td>
                                            <input wire:model.live.debounce.300ms="locations.{{ $index }}.name"
                                                class="form-control @error('locations.' . $index . '.name') is-invalid @enderror"
                                                placeholder="Location name">
                                            @error('locations.' . $index . '.name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="text-center">
                                            <input type="radio"
                                                class="form-check-input m-0"
                                                name="default_location"
                                                wire:click="setDefaultLocation('{{ $location['key'] }}')"
                                                @checked($location['is_default'])>
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                wire:click="removeLocation({{ $index }})"
                                                class="btn btn-icon btn-outline-danger"
                                                @disabled(count($locations) <= 1)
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
                                @endforeach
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
                                    @foreach($locations as $location)
                                        <th class="text-center">{{ $location['name'] ?: 'New Location' }}</th>
                                    @endforeach
                                    <th class="text-center">Location Total</th>
                                    <th class="text-center">Saved Total</th>
                                    <th class="text-center">Difference</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    @php
                                        $locationTotal = $this->productLocationTotal($product->id);
                                        $difference = $locationTotal - (float) $product->quantity;
                                        $isEditing = $editingProductId === $product->id;
                                    @endphp
                                    <tr wire:key="product-row-{{ $product->id }}">
                                        <td>
                                            <div class="fw-semibold">{{ $product->name }}</div>
                                            <div class="text-secondary small">{{ $product->code }}</div>
                                        </td>

                                        @foreach($locations as $location)
                                            <td class="text-center" style="min-width: 140px;">
                                                <input type="number"
                                                    min="0"
                                                    step="0.01"
                                                    wire:model.live.debounce.300ms="productQuantities.{{ $product->id }}.{{ $location['key'] }}"
                                                    class="form-control text-end"
                                                    @disabled(!$isEditing || empty($location['id']))>
                                            </td>
                                        @endforeach

                                        <td class="text-center fw-semibold">{{ number_format($locationTotal, 2) }}</td>
                                        <td class="text-center">{{ number_format($product->quantity, 2) }}</td>
                                        <td class="text-center">
                                            @if(abs($difference) < 0.00001)
                                                <span class="badge bg-success-lt">Matched</span>
                                            @else
                                                <span class="badge bg-warning-lt">{{ $difference > 0 ? '+' : '' }}{{ number_format($difference, 2) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($isEditing)
                                                <button type="button"
                                                    wire:click="fillProductDefault({{ $product->id }})"
                                                    class="btn btn-outline-secondary btn-sm"
                                                    @disabled($hasUnsavedLocations)>
                                                    Reset
                                                </button>
                                                <button type="button"
                                                    wire:click="cancelProductEdit"
                                                    class="btn btn-outline-secondary btn-sm">
                                                    Cancel
                                                </button>
                                                <button type="button"
                                                    wire:click="saveProductStock({{ $product->id }})"
                                                    class="btn btn-primary btn-sm"
                                                    wire:loading.attr="disabled"
                                                    @disabled($hasUnsavedLocations)>
                                                    Save
                                                </button>
                                            @else
                                                <button type="button"
                                                    wire:click="editProduct({{ $product->id }})"
                                                    class="btn btn-outline-primary btn-sm"
                                                    @disabled($hasUnsavedLocations)>
                                                    Edit
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ count($locations) + 5 }}" class="text-center text-secondary">
                                            No products found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

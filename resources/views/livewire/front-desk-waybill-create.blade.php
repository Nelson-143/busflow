<div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($lastWaybill)
        <div class="alert alert-info d-flex justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-semibold">{{ $lastWaybill['tracking_number'] }} created</div>
                <div class="text-secondary">Print now or continue with the next customer.</div>
            </div>
            <div class="btn-list flex-nowrap">
                <a href="{{ $lastWaybill['receipt_url'] }}" target="_blank" class="btn btn-primary">Print receipt</a>
                <a href="{{ $lastWaybill['label_url'] }}" target="_blank" class="btn">Print label</a>
                <a href="{{ $lastWaybill['grn_url'] }}" target="_blank" class="btn">Print GRN</a>
                <a href="{{ $lastWaybill['show_url'] }}" class="btn">Open</a>
            </div>
        </div>
    @endif

    <form wire:submit="save" class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Linked customer</label>
                    <select wire:model="customer_id" class="form-select">
                        <option value="">Walk-in customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Service</label>
                    <select wire:model="service_type" class="form-select">
                        <option value="regular">Regular</option>
                        <option value="express">Express</option>
                        <option value="same_day">Same day</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Print after save</label>
                    <select wire:model="print_after_save" class="form-select">
                        <option value="receipt">Receipt</option>
                        <option value="label">Label</option>
                        <option value="grn">GRN</option>
                        <option value="none">Do not open print</option>
                    </select>
                </div>

                <div class="col-12"><hr class="my-1"></div>

                <div class="col-md-6">
                    <label class="form-label required">Sender name</label>
                    <input wire:model="shipper_name" class="form-control @error('shipper_name') is-invalid @enderror" required>
                    @error('shipper_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Sender phone</label>
                    <input wire:model="shipper_phone" class="form-control @error('shipper_phone') is-invalid @enderror" required>
                    @error('shipper_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Receiver name</label>
                    <input wire:model="consignee_name" class="form-control @error('consignee_name') is-invalid @enderror" required>
                    @error('consignee_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Receiver phone</label>
                    <input wire:model="consignee_phone" class="form-control @error('consignee_phone') is-invalid @enderror" required>
                    @error('consignee_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12"><hr class="my-1"></div>

                <div class="col-md-4">
                    <label class="form-label">Saved route</label>
                        <select wire:model.live="selected_route" class="form-select">
                            <option value="">Choose route or type places</option>
                            @foreach($routeOptions as $route)
                                @php($routeStops = $route['stops'] ?? [])
                                <option value="{{ $loop->index }}">{{ $route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? '')) }} @if($routeStops) · via {{ implode(', ', $routeStops) }} @endif @if(!empty($route['distance_km'])) · {{ $route['distance_km'] }} km @endif</option>
                            @endforeach
                        </select>
                        @if($selected_route_stops)
                            <div class="form-hint mt-1">{{ $selected_route_stops }}</div>
                        @endif
                </div>
                @if(count($route_stop_options))
                    <div class="col-md-4">
                        <label class="form-label">Delivery stop</label>
                        <select wire:model.live="selected_delivery_stop" class="form-select">
                            @foreach($route_stop_options as $stop)
                                <option value="{{ $stop }}">{{ $stop }}</option>
                            @endforeach
                        </select>
                        <div class="form-hint">Use this when the package is dropped before the final destination.</div>
                    </div>
                @endif
                <div class="col-md-4">
                    <label class="form-label required">Pickup place</label>
                    <input wire:model="origin_location" class="form-control @error('origin_location') is-invalid @enderror" required>
                    @error('origin_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Delivery place</label>
                    <input wire:model="destination_location" class="form-control @error('destination_location') is-invalid @enderror" required>
                    @error('destination_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12"><hr class="my-1"></div>

                <div class="col-md-4">
                    <label class="form-label required">Package name</label>
                    <input wire:model="package_name" class="form-control @error('package_name') is-invalid @enderror" placeholder="Shoes, phone, spare parts..." required>
                    @error('package_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label required">Weight (kg)</label>
                    <input type="number" step="0.01" wire:model="weight_kg" class="form-control @error('weight_kg') is-invalid @enderror" required>
                    @error('weight_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label required">Pieces</label>
                    <input type="number" min="1" wire:model="pieces" class="form-control @error('pieces') is-invalid @enderror" required>
                    @error('pieces')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label">Package value</label>
                    <input type="number" step="0.01" min="0" wire:model="declared_value" class="form-control @error('declared_value') is-invalid @enderror">
                    @error('declared_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label required">Transport fee</label>
                    <input type="number" step="0.01" min="0" wire:model="amount" class="form-control @error('amount') is-invalid @enderror" required>
                    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Payment</label>
                    <select wire:model="payment_method" class="form-select">
                        <option value="cash">Cash</option>
                        <option value="mobile_money">M-Pesa / mobile money</option>
                        <option value="card">Card</option>
                        <option value="credit_account">Credit account</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <label class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" wire:model="is_fragile" value="1">
                        <span class="form-check-label">Fragile package</span>
                    </label>
                </div>

                <div class="col-12">
                    <button class="btn btn-outline-secondary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#optionalWaybillDetails" aria-expanded="false">
                        More details
                    </button>
                    <div class="collapse mt-3" id="optionalWaybillDetails" wire:ignore.self>
                        <div class="border rounded p-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Sender email</label>
                                    <input type="email" wire:model="shipper_email" class="form-control @error('shipper_email') is-invalid @enderror">
                                    @error('shipper_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Payment note / code</label>
                                    <input wire:model="payment_reference" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Length (cm)</label>
                                    <input type="number" step="0.01" wire:model="length_cm" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Width (cm)</label>
                                    <input type="number" step="0.01" wire:model="width_cm" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Height (cm)</label>
                                    <input type="number" step="0.01" wire:model="height_cm" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Package details</label>
                                    <textarea wire:model="package_description" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Notes</label>
                                    <textarea wire:model="notes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <a href="{{ route('front-desk.waybills.index') }}" class="btn">Back</a>
            <button class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">Save waybill</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
        </div>
    </form>
</div>

@script
<script>
    $wire.on('open-print-window', (event) => {
        const payload = Array.isArray(event) ? event[0] : event;
        if (payload?.url) {
            window.open(payload.url, '_blank');
        }
    });
</script>
@endscript

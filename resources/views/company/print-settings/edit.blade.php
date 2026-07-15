@extends('layouts.tabler')

@section('title', 'Company Settings')

@section('content')
@php
    $expenseMethods = [
        'cash' => 'Cash',
        'advance' => 'Driver advance',
        'partner_station' => 'Partner station',
        'fuel_card' => 'Fuel card',
        'company_account' => 'Company account',
        'purchase_order' => 'Purchase order',
        'workshop' => 'Workshop',
    ];
    $approvalWorkflows = [
        'dispatcher' => 'Dispatcher',
        'owner' => 'Owner',
        'accountant' => 'Accountant',
    ];
    $approvalRoleOptions = $approvalRoleOptions ?? [
        'company_admin' => 'Company admin / owner',
        'dispatcher' => 'Dispatcher',
        'accountant' => 'Accountant',
    ];
    $settingsSection = request('section', 'branding');
@endphp

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Company settings</div>
                <h2 class="page-title">Company Settings</h2>
                <div class="text-secondary mt-1">Manage company branding, printouts, routes, and counter policies from one place.</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('owner.settings.print-template.preview') }}" class="btn" target="_blank">Preview</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(isset($errors) && $errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        {{-- Settings sections: one focused area at a time instead of five forms stacked in one scroll --}}
        <ul class="nav nav-pills mb-3 flex-wrap" data-bs-toggle="tabs">
            <li class="nav-item"><a class="nav-link {{ $settingsSection === 'branding' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-branding">Branding &amp; documents</a></li>
            <li class="nav-item"><a class="nav-link {{ $settingsSection === 'operations' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-operations">Operations setup</a></li>
            <li class="nav-item"><a class="nav-link {{ $settingsSection === 'booking' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-booking">Booking setup</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-finance">Finance &amp; expenses</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-integrations">Integrations</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-public-tracking">Public tracking</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-checklists">Workshop checklists</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-unclaimed">Unclaimed packages</a></li>
            <li class="nav-item"><a class="nav-link text-danger" data-bs-toggle="tab" href="#tab-danger">Danger zone</a></li>
        </ul>

        <div class="tab-content">

            {{-- Branding & documents --}}
            <div class="tab-pane {{ $settingsSection === 'branding' ? 'active show' : '' }}" id="tab-branding">
                <form method="POST" enctype="multipart/form-data" action="{{ route('owner.settings.print-template.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Company identity</h3>
                                    <div class="card-subtitle">Shown on the driver portal, customer tracking, invoices, receipts, labels, and GRNs.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Company display name</label><input name="brand_name" class="form-control" value="{{ old('brand_name', $print['brand_name']) }}"></div>
                                    <div class="col-md-6"><label class="form-label">Tax ID / TIN</label><input name="tax_id" class="form-control" value="{{ old('tax_id', $print['tax_id']) }}"></div>
                                    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $print['phone']) }}"></div>
                                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $print['email']) }}"></div>
                                    <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $print['address']) }}</textarea></div>
                                    <div class="col-12"><hr class="my-1"></div>
                                    <div class="col-md-6"><label class="form-label">Accent color</label><input type="color" name="accent_color" class="form-control form-control-color" value="{{ old('accent_color', $print['accent_color']) }}"></div>
                                    <div class="col-md-6"><label class="form-label">Thermal paper width</label><select name="thermal_width" class="form-select"><option value="80" @selected((int)old('thermal_width',$print['thermal_width'])===80)>80 mm</option><option value="58" @selected((int)old('thermal_width',$print['thermal_width'])===58)>58 mm</option></select></div>
                                    <div class="col-12"><label class="form-label">Invoice terms</label><textarea name="invoice_terms" class="form-control" rows="3">{{ old('invoice_terms', $print['invoice_terms']) }}</textarea></div>
                                    <div class="col-12"><label class="form-label">GRN terms / conditions</label><textarea name="grn_terms" class="form-control" rows="4">{{ old('grn_terms', $print['grn_terms']) }}</textarea><div class="form-hint">These conditions print on the Goods Received Note.</div></div>
                                    <div class="col-12"><label class="form-label">Thermal receipt footer</label><textarea name="footer_note" class="form-control" rows="2">{{ old('footer_note', $print['footer_note']) }}</textarea></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Logo</h3></div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <img id="company-logo-preview" src="{{ !empty($print['logo_url']) ? asset('storage/'.$print['logo_url']) : asset('frontend/assets/img/favicon.png') }}" alt="Logo preview" class="border" style="width:128px;height:128px;border-radius:50%;object-fit:cover;">
                                    <div class="text-secondary mt-2">Logo preview</div>
                                </div>
                                <input id="company-logo-input" type="file" name="logo" class="form-control" accept="image/png,image/jpeg,image/webp">
                                <div class="form-hint">PNG, JPG, or WebP. 120x120 to 1600x1600 pixels. Max 2 MB. Square logos look best.</div>
                                <label class="form-check mt-3">
                                    <input type="checkbox" name="show_logo" value="1" class="form-check-input" @checked(old('show_logo', $print['show_logo']))>
                                    <span class="form-check-label">Show logo on printouts</span>
                                </label>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Save company and documents</button></div>
                        </div>
                    </div>
                </form>

                <div class="mt-3">
                    <div class="text-secondary text-uppercase small fw-semibold mb-2">Document previews</div>
                    <div class="row row-cards">
                        @foreach($documents as $key => $document)
                            <div class="col-md-3">
                                <a href="{{ route('owner.settings.print-template.preview', $key) }}" target="_blank" class="card h-100 text-reset text-decoration-none tf-action-card">
                                    <div class="card-body">
                                        <div class="subheader">Document</div>
                                        <h3 class="mb-1">{{ $document['name'] }}</h3>
                                        <div class="text-secondary">{{ $document['description'] }}</div>
                                        <div class="mt-3"><span class="btn btn-sm">Preview</span></div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- BusFlow operational configuration --}}
            <div class="tab-pane {{ $settingsSection === 'operations' ? 'active show' : '' }}" id="tab-operations">
                <div class="card mb-3"><div class="card-body"><div class="row align-items-center g-3"><div class="col"><div class="subheader">Structured BusFlow configuration</div><h2 class="mb-1">Build the operation in the correct order</h2><div class="text-secondary">Branches and passenger routes here replace the older manual station and route lists. Fleet vehicles, drivers, finance and company identity continue using their existing modules.</div></div><div class="col-auto"><a href="{{ route('owner.busflow-setup.index') }}" class="btn btn-primary">Open guided setup</a></div></div></div></div>
                <div class="row row-cards">
                    @foreach([
                        ['branches','1','Branches','Ticket offices, parcel desks, boarding and collection locations.'],
                        ['routes','2','Routes & stops','Passenger corridors with properly ordered intermediate stops.'],
                        ['layouts','3','Seat layouts','Reusable visual layouts; no duplicate configuration per departure.'],
                        ['buses','4','Bus profiles','Extend vehicles already maintained in Fleet with seats and passenger capacity.'],
                        ['schedules','5','Recurring schedules','Reusable operating days, departure time, service class and base fare.'],
                        ['departures','6','Departure generation','Create dated seat inventory from a schedule and assigned bus.'],
                        ['crew','7','Crew configuration','Connect existing drivers and add conductors, hostesses and inspectors.'],
                    ] as [$key,$number,$title,$description])
                    <div class="col-md-6 col-xl-4"><a href="{{ route('owner.busflow-setup.index', ['section'=>$key]) }}" class="card h-100 text-reset text-decoration-none tf-action-card"><div class="card-body"><div class="d-flex gap-3"><span class="avatar bg-blue-lt">{{ $number }}</span><div><h3 class="card-title mb-1">{{ $title }}</h3><div class="text-secondary">{{ $description }}</div></div></div></div></a></div>
                    @endforeach
                </div>
                <div class="alert alert-info mt-4 mb-0"><strong>Already configured elsewhere:</strong> company name, logo and contacts stay in Branding; vehicles stay in Fleet; drivers stay in Drivers; finance and currency stay in Finance settings. BusFlow references those records rather than asking you to enter them again.</div>
                <form method="POST" action="{{ route('owner.settings.busflow-options.update') }}" class="card mt-4">@csrf
                    <div class="card-header"><div><h3 class="card-title">Passenger service choices</h3><div class="card-subtitle">Define the service classes and amenities used by this company. They appear automatically in Operations Setup.</div></div></div>
                    <div class="card-body"><div class="row g-4">
                        <div class="col-md-6"><label class="form-label">Service classes</label><textarea name="service_classes" rows="7" class="form-control" required>{{ old('service_classes', collect($busflowServiceClasses)->map(fn($label,$key)=>$key.'|'.$label)->implode("\n")) }}</textarea><div class="form-hint">One per line. Use <code>code|Customer label</code>, for example <code>executive|Executive Coach</code>.</div></div>
                        <div class="col-md-6"><label class="form-label">Amenities</label><textarea name="amenities" rows="7" class="form-control">{{ old('amenities', collect($busflowAmenities)->map(fn($label,$key)=>$key.'|'.$label)->implode("\n")) }}</textarea><div class="form-hint">Each operator can describe its real onboard offering; remove choices the company does not provide.</div></div>
                    </div></div><div class="card-footer text-end"><button class="btn btn-primary">Save passenger choices</button></div>
                </form>
            </div>

            {{-- Passenger booking channel and digital ticket configuration --}}
            <div class="tab-pane {{ $settingsSection === 'booking' ? 'active show' : '' }}" id="tab-booking">
                <div class="row g-4"><div class="col-lg-8">
                    <div class="card mb-4"><div class="card-header"><div><h3 class="card-title">Operator booking link</h3><div class="card-subtitle">Use this URL on the company website, WhatsApp, social pages and QR campaigns.</div></div><div class="card-actions"><a href="{{ $storefront->booking_url }}" target="_blank" class="btn btn-sm">Preview</a></div></div><div class="card-body"><div class="input-group"><input id="settings-booking-url" class="form-control" value="{{ $storefront->booking_url }}" readonly><button type="button" class="btn btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('settings-booking-url').value);this.textContent='Copied'">Copy link</button></div><div class="form-hint">Company name, logo, phone, email and accent color come from Branding &amp; documents.</div></div></div>
                    <form method="POST" action="{{ route('owner.settings.booking-channel.update') }}" class="card mb-4">@csrf @method('PUT')<div class="card-header"><div><h3 class="card-title">Booking channel rules</h3><div class="card-subtitle">Only passenger-channel behavior is configured here.</div></div></div><div class="card-body"><div class="row g-3"><div class="col-md-6"><label class="form-label">Booking URL name</label><div class="input-group"><span class="input-group-text">/book/</span><input name="slug" value="{{ old('slug',$storefront->slug) }}" class="form-control" required></div></div><div class="col-md-6"><label class="form-label">Custom domain <span class="text-secondary">optional</span></label><input name="custom_domain" value="{{ old('custom_domain',$storefront->custom_domain) }}" class="form-control" placeholder="booking.operator.co.tz"></div><div class="col-12"><label class="form-label">Passenger welcome message</label><textarea name="welcome_message" rows="2" class="form-control">{{ old('welcome_message',$storefront->welcome_message) }}</textarea></div><div class="col-12"><label class="form-label">Boarding instructions</label><textarea name="boarding_note" rows="2" class="form-control">{{ old('boarding_note',$storefront->boarding_note) }}</textarea></div><div class="col-12"><label class="form-label">Refund summary</label><textarea name="refund_policy" rows="3" class="form-control">{{ old('refund_policy',$storefront->refund_policy) }}</textarea></div><div class="col-md-6"><label class="form-label">Maximum advance booking</label><div class="input-group"><input type="number" name="maximum_advance_booking_days" value="{{ $storefront->maximum_advance_booking_days }}" class="form-control"><span class="input-group-text">days</span></div></div><div class="col-md-6"><label class="form-label">Seat hold window</label><div class="input-group"><input type="number" name="seat_hold_minutes" value="{{ $storefront->seat_hold_minutes }}" class="form-control"><span class="input-group-text">minutes</span></div></div><div class="col-md-6"><label class="form-check form-switch"><input type="hidden" name="allow_guest_booking" value="0"><input class="form-check-input" type="checkbox" name="allow_guest_booking" value="1" @checked($storefront->allow_guest_booking)><span class="form-check-label">Allow guest booking</span></label></div><div class="col-md-6"><label class="form-check form-switch"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" @checked($storefront->is_published)><span class="form-check-label">Publish passenger storefront</span></label></div></div></div><div class="card-footer text-end"><button class="btn btn-primary">Save booking rules</button></div></form>

                    <form method="POST" enctype="multipart/form-data" action="{{ route('owner.settings.ticket-template.update') }}" class="card">@csrf<div class="card-header"><div><h3 class="card-title">Digital ticket template</h3><div class="card-subtitle">Upload an operator sample, then map BusFlow booking fields onto it.</div></div></div><div class="card-body"><div class="row g-3"><div class="col-md-6"><label class="form-label">Template name</label><input name="name" value="{{ old('name',$ticketTemplate->name) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Sample ticket</label><input type="file" name="sample" accept="application/pdf,image/png,image/jpeg,image/webp" class="form-control"><div class="form-hint">PDF, PNG, JPG or WebP · maximum 5 MB.</div></div><div class="col-md-6"><label class="form-label">Canvas width</label><input type="number" name="page_width" value="{{ $ticketTemplate->render_settings['page_width'] ?? 800 }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Canvas height</label><input type="number" name="page_height" value="{{ $ticketTemplate->render_settings['page_height'] ?? 400 }}" class="form-control" required></div></div><hr><div class="d-flex justify-content-between align-items-center mb-3"><div><h3 class="card-title mb-1">Field mapping</h3><div class="text-secondary">Positions use percentages so the mapping scales across screen, PDF and print sizes.</div></div><span class="badge bg-blue-lt">X / Y = 0–100%</span></div><div class="table-responsive"><table class="table table-vcenter"><thead><tr><th>Use</th><th>BusFlow field</th><th>Printed label</th><th style="width:90px">X %</th><th style="width:90px">Y %</th><th style="width:100px">Font</th></tr></thead><tbody>@foreach($ticketFields as $key=>$defaultLabel)@php($mapping=$ticketTemplate->field_mapping[$key] ?? [])<tr><td><input type="hidden" name="fields[{{ $key }}][visible]" value="0"><input type="checkbox" class="form-check-input" name="fields[{{ $key }}][visible]" value="1" @checked($mapping['visible'] ?? in_array($key,['ticket_number','qr_code','passenger_name','origin','destination','departure_date','departure_time','seat_number','fare']))></td><td><code>{{ $key }}</code><div class="text-secondary small">{{ $defaultLabel }}</div></td><td><input name="fields[{{ $key }}][label]" value="{{ $mapping['label'] ?? $defaultLabel }}" class="form-control form-control-sm"></td><td><input type="number" step=".1" min="0" max="100" name="fields[{{ $key }}][x]" value="{{ $mapping['x'] ?? 5 }}" class="form-control form-control-sm"></td><td><input type="number" step=".1" min="0" max="100" name="fields[{{ $key }}][y]" value="{{ $mapping['y'] ?? 5 }}" class="form-control form-control-sm"></td><td><input type="number" min="6" max="40" name="fields[{{ $key }}][font_size]" value="{{ $mapping['font_size'] ?? 12 }}" class="form-control form-control-sm"></td></tr>@endforeach</tbody></table></div></div><div class="card-footer d-flex justify-content-between align-items-center"><span class="text-secondary">{{ $ticketTemplate->sample_original_name ?: 'No sample uploaded yet' }}</span><button class="btn btn-primary">Save ticket mapping</button></div></form>
                </div><div class="col-lg-4">
                    <div class="card mb-4"><div class="card-header"><h3 class="card-title">Booking readiness</h3></div><div class="list-group list-group-flush">@foreach($bookingReadiness as $label=>$ready)<div class="list-group-item d-flex justify-content-between"><span>{{ $label }}</span><span class="badge bg-{{ $ready?'success':'warning' }}-lt">{{ $ready?'Ready':'Required' }}</span></div>@endforeach</div><div class="card-footer"><a href="{{ route('owner.settings.index',['section'=>'operations']) }}" class="btn w-100">Complete Operations Setup</a></div></div>
                    <div class="card"><div class="card-header"><h3 class="card-title">Uploaded sample</h3></div><div class="card-body text-center">@if($ticketTemplate->sample_path)@if(str_contains($ticketTemplate->sample_mime ?? '','pdf'))<a href="{{ asset('storage/'.$ticketTemplate->sample_path) }}" target="_blank" class="btn">Open sample PDF</a>@else<img src="{{ asset('storage/'.$ticketTemplate->sample_path) }}" alt="Ticket sample" class="img-fluid rounded border">@endif@else<div class="py-5 text-secondary">Upload the company’s existing ticket design to begin mapping.</div>@endif</div></div>
                </div></div>
            </div>

            {{-- Public tracking --}}
            <div class="tab-pane" id="tab-public-tracking">
                <form method="POST" action="{{ route('owner.settings.public-tracking.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Customer tracking visibility</h3>
                                    <div class="card-subtitle">Choose what customers can see after OTP verification. Exact live maps stay internal to operations.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach([
                                        'show_status' => ['Status', 'Current shipment status or stage.'],
                                        'show_region' => ['Region', 'Approximate movement area, not exact GPS.'],
                                        'show_eta' => ['ETA', 'Planned arrival or collection estimate.'],
                                        'show_progress' => ['Progress', 'Simple customer-friendly progress bar.'],
                                        'show_timeline' => ['Timeline', 'Confirmed logistics milestones.'],
                                        'show_company_contact' => ['Company contact', 'Phone contact for the transporter.'],
                                    ] as $key => [$label, $hint])
                                        <div class="col-md-6">
                                            <label class="form-check form-switch border rounded p-3 h-100 tf-toggle-card">
                                                <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $publicTracking[$key] ?? false))>
                                                <span class="tf-toggle-copy">
                                                    <span class="form-check-label fw-semibold">{{ $label }}</span>
                                                    <span class="d-block text-secondary small mt-1">{{ $hint }}</span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <hr>

                                <div class="subheader mb-2">Sensitive details</div>
                                <div class="row g-3">
                                    @foreach([
                                        'show_vehicle_registration' => ['Vehicle registration', 'Only show if your company wants customers to see truck identity.'],
                                        'show_driver_name' => ['Driver name', 'Usually better kept internal for privacy.'],
                                        'show_last_update' => ['Last driver update', 'Can increase support questions if the driver is stopped or offline.'],
                                    ] as $key => [$label, $hint])
                                        <div class="col-md-4">
                                            <label class="form-check form-switch border rounded p-3 h-100 tf-toggle-card">
                                                <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $publicTracking[$key] ?? false))>
                                                <span class="tf-toggle-copy">
                                                    <span class="form-check-label fw-semibold">{{ $label }}</span>
                                                    <span class="d-block text-secondary small mt-1">{{ $hint }}</span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Save public tracking</button></div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="subheader">Recommended setup</div>
                                <div class="h3 mb-2">Progress, region, ETA, timeline</div>
                                <div class="text-secondary">This keeps customers informed without exposing exact truck movement or private driver details.</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Integrations --}}
            <div class="tab-pane" id="tab-integrations">
                <form method="POST" action="{{ route('owner.settings.zoho-books.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Zoho Books</h3>
                                    <div class="card-subtitle">Manual sync for invoices, payments, expenses and workshop purchase orders. Available from Flow Scale and above.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-check form-switch tf-toggle-card border rounded p-3">
                                            <input type="hidden" name="enabled" value="0">
                                            <input class="form-check-input" type="checkbox" name="enabled" value="1" @checked((bool)($zohoBooks['enabled'] ?? false))>
                                            <span class="tf-toggle-copy">
                                                <span class="fw-semibold d-block">Enable Zoho Books module</span>
                                                <span class="text-secondary">When enabled, the Books menu appears for allowed users on eligible plans.</span>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Organization ID</label>
                                        <input name="organization_id" class="form-control" value="{{ old('organization_id', $zohoBooks['organization_id'] ?? '') }}" placeholder="Zoho organization id">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Sync mode</label>
                                        <select name="sync_mode" class="form-select">
                                            <option value="manual" selected>Manual only</option>
                                            <option value="automatic" disabled>Automatic, later</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Income account</label>
                                        <input name="income_account" class="form-control" value="{{ old('income_account', $zohoBooks['income_account'] ?? '') }}" placeholder="Transport income">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Expense account</label>
                                        <input name="expense_account" class="form-control" value="{{ old('expense_account', $zohoBooks['expense_account'] ?? '') }}" placeholder="Operating expenses">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Tax mapping</label>
                                        <textarea name="tax_mapping" rows="3" class="form-control" placeholder="VAT 18% = Zoho VAT Output">{{ old('tax_mapping', $zohoBooks['tax_mapping'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center gap-3">
                                <div class="text-secondary">TruckFlow remains the operations system. Zoho Books remains the accounting system.</div>
                                <button class="btn btn-primary">Save Zoho settings</button>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="subheader">V1 behavior</div>
                                <ul class="list-unstyled text-secondary mb-0">
                                    <li>Manual sync only</li>
                                    <li>Tenant records only</li>
                                    <li>No automatic background push yet</li>
                                    <li>OAuth/API client comes after mapping is confirmed</li>
                                </ul>
                            </div>
                        </div>
                    </div> -->
                </form>
            </div>

            {{-- Finance & expenses --}}
            <div class="tab-pane" id="tab-finance">
                <form method="POST" action="{{ route('owner.settings.finance.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Finance defaults</h3>
                                    <div class="card-subtitle">Used across dashboard totals, invoices, receipts, tax calculations, and driver expense behavior.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Currency</label>
                                        <select class="form-select" name="currency" required>
                                            <option value="TZS" @selected(old('currency', $finance['currency']) === 'TZS')>Tanzanian Shilling (TZS)</option>
                                            <option value="KES" @selected(old('currency', $finance['currency']) === 'KES')>Kenyan Shilling (KES)</option>
                                            <option value="UGX" @selected(old('currency', $finance['currency']) === 'UGX')>Ugandan Shilling (UGX)</option>
                                            <option value="USD" @selected(old('currency', $finance['currency']) === 'USD')>US Dollar (USD)</option>
                                            <option value="EUR" @selected(old('currency', $finance['currency']) === 'EUR')>Euro (EUR)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tax rate (%)</label>
                                        <input type="number" min="0" max="100" step="0.01" name="tax_rate" class="form-control" value="{{ old('tax_rate', $finance['tax_rate']) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Company timezone</label>
                                        <select class="form-select" name="timezone" required>
                                            @foreach($timezoneOptions as $timezone => $label)
                                                <option value="{{ $timezone }}" @selected(old('timezone', $finance['timezone'] ?? 'Africa/Dar_es_Salaam') === $timezone)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-hint">Current company time: {{ now()->format('M d, Y H:i') }}</div>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <label class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="currency_enabled" value="1" @checked(old('currency_enabled', $finance['currency_enabled']))>
                                            <span class="form-check-label">Use this currency in company screens</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-check form-switch border rounded p-3 h-100 tf-toggle-card">
                                            <input class="form-check-input" type="checkbox" name="po_approval_required" value="1" @checked(old('po_approval_required', $procurement['po_approval_required'] ?? false))>
                                            <span class="tf-toggle-copy">
                                                <span class="form-check-label fw-semibold">Require approval before purchase orders are used</span>
                                                <span class="d-block text-secondary small mt-1">Off by default. When off, a PO is approved automatically and can be printed or received immediately.</span>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Purchase order approval flow</label>
                                        <div class="tf-approval-flow">
                                            @php($poFlow = old('po_approval_flow', $procurement['po_approval_flow'] ?? ['company_admin']))
                                            @for($step = 0; $step < 3; $step++)
                                                <select name="po_approval_flow[]" class="form-select">
                                                    <option value="">No step</option>
                                                    @foreach($approvalRoleOptions as $value => $label)
                                                        <option value="{{ $value }}" @selected(($poFlow[$step] ?? null) === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                @if($step < 2)<span class="tf-approval-arrow">→</span>@endif
                                            @endfor
                                        </div>
                                        <div class="form-hint">Example: Dispatcher → Accountant → Owner. Leave later steps empty if not needed.</div>
                                    </div>
                                </div>

                                <hr>

                                <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start mb-3">
                                    <div>
                                        <h3 class="card-title mb-1">Expense policy engine</h3>
                                        <div class="text-secondary">Choose how each expense type is paid and who reviews it. The driver form changes automatically from these rules.</div>
                                    </div>
                                    <span class="badge bg-blue-lt">Category -&gt; Method -&gt; Approval</span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Expense category</th>
                                                <th>Method</th>
                                                <th>Approval</th>
                                                <th>Receipt</th>
                                                <th style="min-width: 240px;">Partner stations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($expensePolicy as $category => $policy)
                                                @php($oldPolicy = old("expense_policy.$category", $policy))
                                                @php($stations = $oldPolicy['partner_stations'] ?? $policy['partner_stations'] ?? [])
                                                @php($stationText = is_array($stations) ? implode("\n", $stations) : $stations)
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold">{{ $policy['label'] }}</div>
                                                        <div class="text-secondary small">{{ ucwords(str_replace('_', ' ', $category)) }}</div>
                                                    </td>
                                                    <td>
                                                        <select name="expense_policy[{{ $category }}][method]" class="form-select">
                                                            @foreach($expenseMethods as $value => $label)
                                                                <option value="{{ $value }}" @selected(($oldPolicy['method'] ?? $policy['method']) === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="expense_policy[{{ $category }}][approval]" class="form-select">
                                                            @foreach($approvalWorkflows as $value => $label)
                                                                <option value="{{ $value }}" @selected(($oldPolicy['approval'] ?? $policy['approval']) === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="expense_policy[{{ $category }}][approval_flow_enabled]" value="0">
                                                        <label class="form-check form-switch mt-2">
                                                            <input class="form-check-input" type="checkbox" name="expense_policy[{{ $category }}][approval_flow_enabled]" value="1" @checked((bool)($oldPolicy['approval_flow_enabled'] ?? $policy['approval_flow_enabled'] ?? false))>
                                                            <span class="form-check-label">Use flow</span>
                                                        </label>
                                                        <div class="tf-approval-flow tf-approval-flow-sm mt-2">
                                                            @php($expenseFlow = $oldPolicy['approval_flow'] ?? $policy['approval_flow'] ?? [($oldPolicy['approval'] ?? $policy['approval'])])
                                                            @for($step = 0; $step < 3; $step++)
                                                                <select name="expense_policy[{{ $category }}][approval_flow][]" class="form-select form-select-sm">
                                                                    <option value="">No step</option>
                                                                    @foreach($approvalRoleOptions as $value => $label)
                                                                        <option value="{{ $value }}" @selected(($expenseFlow[$step] ?? null) === $value)>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @if($step < 2)
                                                                    <span class="tf-approval-arrow">→</span>
                                                                @endif
                                                            @endfor
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="expense_policy[{{ $category }}][receipt_required]" value="0">
                                                        <label class="form-check form-switch mb-0">
                                                            <input class="form-check-input" type="checkbox" name="expense_policy[{{ $category }}][receipt_required]" value="1" @checked((bool)($oldPolicy['receipt_required'] ?? $policy['receipt_required']))>
                                                            <span class="form-check-label">Required</span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <textarea name="expense_policy[{{ $category }}][partner_stations]" rows="2" class="form-control" placeholder="Total Morogoro&#10;Shell Dodoma">{{ $stationText }}</textarea>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between gap-2 align-items-center mt-4 mb-2">
                                    <div>
                                        <h3 class="card-title mb-1">Custom expense categories</h3>
                                        <div class="text-secondary">Add company-specific costs without changing code. These become available in manual expense entry and policy checks.</div>
                                    </div>
                                    <button type="button" class="btn" id="add-expense-category">Add category</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Method</th>
                                                <th>Approval</th>
                                                <th>Receipt</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="expense-categories-body">
                                            @php($categoryRows = old('expense_categories', count($expenseCategories ?? []) ? $expenseCategories : [[]]))
                                            @foreach($categoryRows as $index => $category)
                                                <tr>
                                                    <td><input name="expense_categories[{{ $index }}][label]" class="form-control" value="{{ $category['label'] ?? '' }}" placeholder="e.g. Crane hire"></td>
                                                    <td>
                                                        <select name="expense_categories[{{ $index }}][method]" class="form-select">
                                                            @foreach($expenseMethods as $value => $label)
                                                                <option value="{{ $value }}" @selected(($category['method'] ?? 'cash') === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="expense_categories[{{ $index }}][approval]" class="form-select">
                                                            @foreach($approvalWorkflows as $value => $label)
                                                                <option value="{{ $value }}" @selected(($category['approval'] ?? 'dispatcher') === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="expense_categories[{{ $index }}][approval_flow_enabled]" value="0">
                                                        <label class="form-check form-switch mt-2">
                                                            <input class="form-check-input" type="checkbox" name="expense_categories[{{ $index }}][approval_flow_enabled]" value="1" @checked((bool)($category['approval_flow_enabled'] ?? false))>
                                                            <span class="form-check-label">Use flow</span>
                                                        </label>
                                                        <div class="tf-approval-flow tf-approval-flow-sm mt-2">
                                                            @php($categoryFlow = $category['approval_flow'] ?? [$category['approval'] ?? 'dispatcher'])
                                                            @for($step = 0; $step < 3; $step++)
                                                                <select name="expense_categories[{{ $index }}][approval_flow][]" class="form-select form-select-sm">
                                                                    <option value="">No step</option>
                                                                    @foreach($approvalRoleOptions as $value => $label)
                                                                        <option value="{{ $value }}" @selected(($categoryFlow[$step] ?? null) === $value)>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @if($step < 2)
                                                                    <span class="tf-approval-arrow">→</span>
                                                                @endif
                                                            @endfor
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="expense_categories[{{ $index }}][receipt_required]" value="0">
                                                        <label class="form-check form-switch mb-0">
                                                            <input class="form-check-input" type="checkbox" name="expense_categories[{{ $index }}][receipt_required]" value="1" @checked((bool)($category['receipt_required'] ?? false))>
                                                            <span class="form-check-label">Required</span>
                                                        </label>
                                                    </td>
                                                    <td class="text-end"><button type="button" class="btn btn-icon expense-category-remove" aria-label="Remove category">x</button></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Save finance defaults</button></div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Workshop checklists --}}
            <div class="tab-pane" id="tab-checklists">
                <form method="POST" action="{{ route('owner.settings.maintenance-checklists.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Maintenance checklist templates</h3>
                                    <div class="card-subtitle">Create the checklist types printed on blank job cards and used when office staff enter inspection results.</div>
                                </div>
                                <div class="card-actions">
                                    <button type="button" class="btn btn-primary" id="add-maintenance-checklist">Add checklist</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table card-table align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 22%;">Template</th>
                                            <th style="width: 28%;">Description</th>
                                            <th>Checklist items</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="maintenance-checklists-body">
                                        @php($checklistRows = old('checklists', count($maintenanceChecklists) ? $maintenanceChecklists : [[]]))
                                        @foreach($checklistRows as $index => $checklist)
                                            @php($items = $checklist['items'] ?? [])
                                            @php($itemText = is_array($items) ? implode("\n", $items) : $items)
                                            <tr>
                                                <td><input name="checklists[{{ $index }}][name]" class="form-control" value="{{ $checklist['name'] ?? '' }}" placeholder="Major service"></td>
                                                <td><input name="checklists[{{ $index }}][description]" class="form-control" value="{{ $checklist['description'] ?? '' }}" placeholder="Used for scheduled service"></td>
                                                <td>
                                                    <textarea name="checklists[{{ $index }}][items]" class="form-control" rows="4" placeholder="Engine&#10;Brakes&#10;Tyres">{{ $itemText }}</textarea>
                                                    <div class="form-hint">Put one checklist item per line. These appear as OK / Repair / Critical on the printed blank checklist.</div>
                                                </td>
                                                <td class="text-end"><button type="button" class="btn btn-icon checklist-row-remove" aria-label="Remove checklist">x</button></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <div class="text-secondary">Keep common templates short enough for workshop staff to complete quickly.</div>
                                <button class="btn btn-primary">Save checklists</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Operating stations --}}
            <div class="tab-pane" id="tab-stations">
                <form method="POST" action="{{ route('owner.settings.operating-stations.update') }}" id="operating-stations-form">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">Operating stations</h3>
                                <div class="card-subtitle">Lightweight company locations for team assignment and reporting. This is not full branch accounting.</div>
                            </div>
                            <div class="card-actions">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#operatingStationModal">Add station</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3 mb-3">
                                <div class="col-lg-8">
                                    <div class="border rounded p-3">
                                        <label class="form-check form-switch mb-0">
                                            <input type="checkbox" name="use_for_workshop" value="1" class="form-check-input" @checked(old('use_for_workshop', $operatingStationSettings['use_for_workshop'] ?? false))>
                                            <span class="form-check-label fw-semibold">Use operating stations in workshop and maintenance</span>
                                        </label>
                                        <div class="form-hint">When enabled, job cards, part requests, purchase orders, stock movements and printouts carry the selected operation location.</div>
                                    </div>
                                </div>
                            </div>
                            @php($stationRows = collect(old('stations', $operatingStations))->filter(fn ($station) => filled($station['name'] ?? null))->values())
                            <div class="row row-cards" id="operating-stations-list">
                                @forelse($stationRows as $i => $station)
                                    <div class="col-md-6 col-xl-4" data-station-card>
                                        <div class="card card-sm h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start justify-content-between gap-2">
                                                    <div>
                                                        <div class="fw-semibold" data-station-title>{{ $station['name'] ?? '' }}</div>
                                                        <div class="text-secondary small" data-station-meta>{{ $station['code'] ?? 'No code' }} @if(!empty($station['city'])) · {{ $station['city'] }} @endif</div>
                                                        @if(!empty($station['phone']))<div class="text-secondary small" data-station-phone>{{ $station['phone'] }}</div>@endif
                                                    </div>
                                                    <span class="badge bg-{{ ($station['is_active'] ?? true) ? 'success' : 'secondary' }}-lt" data-station-status>{{ ($station['is_active'] ?? true) ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                                <div class="mt-3 d-flex justify-content-end">
                                                    <button type="button" class="btn btn-sm" data-station-remove>Remove</button>
                                                </div>
                                                <div data-station-inputs>
                                                    <input type="hidden" name="stations[{{ $i }}][name]" value="{{ $station['name'] ?? '' }}" data-station-field="name">
                                                    <input type="hidden" name="stations[{{ $i }}][code]" value="{{ $station['code'] ?? '' }}" data-station-field="code">
                                                    <input type="hidden" name="stations[{{ $i }}][city]" value="{{ $station['city'] ?? '' }}" data-station-field="city">
                                                    <input type="hidden" name="stations[{{ $i }}][phone]" value="{{ $station['phone'] ?? '' }}" data-station-field="phone">
                                                    <input type="hidden" name="stations[{{ $i }}][is_active]" value="{{ ($station['is_active'] ?? true) ? 1 : 0 }}" data-station-field="is_active">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12" data-station-empty>
                                        <div class="empty">
                                            <div class="empty-icon"><i class="ti ti-building-warehouse"></i></div>
                                            <p class="empty-title">No operating stations yet</p>
                                            <p class="empty-subtitle text-secondary">Add stations like Dar, Arusha or Mwanza to assign users and filter reports.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center gap-3">
                            <div class="text-secondary">Use station names consistently in reports, waybill receiving, and team assignment.</div>
                            <button class="btn btn-primary">Save operating stations</button>
                        </div>
                    </div>
                </form>

                <div class="modal modal-blur fade" id="operatingStationModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add operating station</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12"><label class="form-label required">Station name</label><input class="form-control" id="station-modal-name" placeholder="Dar receiving station"></div>
                                    <div class="col-md-6"><label class="form-label">Code</label><input class="form-control" id="station-modal-code" placeholder="DAR"></div>
                                    <div class="col-md-6"><label class="form-label">City / area</label><input class="form-control" id="station-modal-city" placeholder="Dar es Salaam"></div>
                                    <div class="col-12"><label class="form-label">Phone</label><input class="form-control" id="station-modal-phone" placeholder="+255..."></div>
                                    <div class="col-12">
                                        <label class="form-check form-switch mb-0">
                                            <input type="checkbox" class="form-check-input" id="station-modal-active" checked>
                                            <span class="form-check-label">Station is active</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="station-modal-add">Add station</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Routes --}}
            <div class="tab-pane" id="tab-routes">
                <form method="POST" action="{{ route('owner.settings.routes.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Company routes</h3>
                                    <div class="card-subtitle">Save common routes and planned route distance. At trip end, odometer readings record the actual kilometers used.</div>
                                </div>
                                <div class="card-actions">
                                    <button type="button" class="btn btn-primary" id="add-company-route">Add route</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table card-table">
                                    <thead><tr><th>Route name</th><th>Pickup place</th><th>Delivery place</th><th>Default stops</th><th>Planned distance (km)</th><th></th></tr></thead>
                                    <tbody id="company-routes-body">
                                        @php($routeRows = old('routes', count($savedRoutes) ? $savedRoutes : [[]]))
                                        @foreach($routeRows as $index => $route)
                                            @php($routeStops = $route['stops'] ?? [])
                                            @php($routeStopText = is_array($routeStops) ? implode("\n", $routeStops) : $routeStops)
                                            <tr>
                                                <td><input name="routes[{{ $index }}][name]" class="form-control" value="{{ $route['name'] ?? '' }}" placeholder="Dar to Arusha"></td>
                                                <td><input name="routes[{{ $index }}][origin]" class="form-control" value="{{ $route['origin'] ?? '' }}" placeholder="Dar es Salaam"></td>
                                                <td><input name="routes[{{ $index }}][destination]" class="form-control" value="{{ $route['destination'] ?? '' }}" placeholder="Arusha"></td>
                                                <td><textarea name="routes[{{ $index }}][stops]" class="form-control" rows="2" placeholder="Morogoro&#10;Iringa">{{ $routeStopText }}</textarea></td>
                                                <td><input type="number" step="0.01" min="0" name="routes[{{ $index }}][distance_km]" class="form-control" value="{{ $route['distance_km'] ?? '' }}" placeholder="620"></td>
                                                <td class="text-end"><button type="button" class="btn btn-icon route-row-remove" aria-label="Remove route">x</button></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <div class="text-secondary">Put one stop per line. For Dar to Njombe via Morogoro, enter Morogoro as a stop. Distance is the full planned route distance.</div>
                                <button class="btn btn-primary">Save routes</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Unclaimed packages --}}
            <div class="tab-pane" id="tab-unclaimed">
                <form method="POST" action="{{ route('owner.settings.unclaimed-policy.update') }}" class="row row-cards">
                    @csrf
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">Unclaimed package policy</h3>
                                    <div class="card-subtitle">Storage fees are optional. Disable them for companies that only send reminders and returns.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4"><label class="form-label">First reminder after days</label><input type="number" min="0" name="first_reminder_days" class="form-control" value="{{ old('first_reminder_days', $unclaimedPolicy['first_reminder_days']) }}"></div>
                                    <div class="col-md-4"><label class="form-label">Second reminder after days</label><input type="number" min="0" name="second_reminder_days" class="form-control" value="{{ old('second_reminder_days', $unclaimedPolicy['second_reminder_days']) }}"></div>
                                    <div class="col-md-4"><label class="form-label">Mark unclaimed after days</label><input type="number" min="0" name="mark_unclaimed_days" class="form-control" value="{{ old('mark_unclaimed_days', $unclaimedPolicy['mark_unclaimed_days']) }}"></div>
                                    <div class="col-md-4"><label class="form-label">Notify sender after days</label><input type="number" min="0" name="notify_shipper_days" class="form-control" value="{{ old('notify_shipper_days', $unclaimedPolicy['notify_shipper_days']) }}"></div>
                                    <div class="col-md-4"><label class="form-label">Return after days</label><input type="number" min="0" name="return_initiated_days" class="form-control" value="{{ old('return_initiated_days', $unclaimedPolicy['return_initiated_days']) }}"></div>
                                    <div class="col-md-4"><label class="form-label">Abandon after days</label><input type="number" min="0" name="abandoned_days" class="form-control" value="{{ old('abandoned_days', $unclaimedPolicy['abandoned_days']) }}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Storage fees</h3></div>
                            <div class="card-body">
                                <label class="form-check form-switch mb-3">
                                    <input type="checkbox" name="storage_fees_enabled" value="1" class="form-check-input" @checked(old('storage_fees_enabled', $unclaimedPolicy['storage_fees_enabled']))>
                                    <span class="form-check-label">Enable storage fees</span>
                                </label>
                                <div class="mb-3"><label class="form-label">Fee starts after days</label><input type="number" min="0" name="storage_fee_start_days" class="form-control" value="{{ old('storage_fee_start_days', $unclaimedPolicy['storage_fee_start_days']) }}"></div>
                                <div class="mb-3"><label class="form-label">Daily fee amount</label><input type="number" min="0" step="0.01" name="storage_fee_amount" class="form-control" value="{{ old('storage_fee_amount', $unclaimedPolicy['storage_fee_amount']) }}"></div>
                                <div class="text-secondary">When disabled, packages can still be reminded, returned, or abandoned without any fee.</div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Save policy</button></div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Danger zone --}}
            <div class="tab-pane" id="tab-danger">
                <div class="row row-cards">
                    <div class="col-12">
                        <div class="card border-danger">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title text-danger">Start fresh</h3>
                                    <div class="card-subtitle">Clear this tenant's operational records after email confirmation.</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 align-items-center">
                                    <div class="col-lg">
                                        <div class="text-secondary">
                                            This keeps company settings, users, roles, and subscription records, but clears operational data such as vehicles, drivers, customers, trips, waybills, invoices, expenses, workshop records, and tracking records.
                                        </div>
                                    </div>
                                    <div class="col-lg-auto">
                                        <form method="POST" action="{{ route('owner.settings.tenant-reset.request') }}" onsubmit="return confirm('Send a confirmation email to start fresh? No data will be deleted until the email link is opened.')">
                                            @csrf
                                            <button class="btn btn-outline-danger">Email fresh start confirmation</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="subheader">Account safety</div>
                                <h3>Delete account</h3>
                                <div class="text-secondary">Account deletion stays under the profile security area. Company settings should not expose destructive actions during normal operations.</div>
                                <a href="{{ route('profile.edit') }}" class="btn mt-3">Open profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<template id="company-route-row-template">
    <tr>
        <td><input data-route-field="name" class="form-control" placeholder="Dar to Arusha"></td>
        <td><input data-route-field="origin" class="form-control" placeholder="Dar es Salaam"></td>
        <td><input data-route-field="destination" class="form-control" placeholder="Arusha"></td>
        <td><textarea data-route-field="stops" class="form-control" rows="2" placeholder="Morogoro&#10;Iringa"></textarea></td>
        <td><input data-route-field="distance_km" type="number" step="0.01" min="0" class="form-control" placeholder="620"></td>
        <td class="text-end"><button type="button" class="btn btn-icon route-row-remove" aria-label="Remove route">x</button></td>
    </tr>
</template>

<template id="expense-category-row-template">
    <tr>
        <td><input data-expense-category-field="label" class="form-control" placeholder="e.g. Crane hire"></td>
        <td>
            <select data-expense-category-field="method" class="form-select">
                @foreach($expenseMethods as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select data-expense-category-field="approval" class="form-select">
                @foreach($approvalWorkflows as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <input data-expense-category-field="approval_flow_enabled_hidden" type="hidden" value="0">
            <label class="form-check form-switch mt-2">
                <input data-expense-category-field="approval_flow_enabled" class="form-check-input" type="checkbox" value="1">
                <span class="form-check-label">Use flow</span>
            </label>
            <div class="tf-approval-flow tf-approval-flow-sm mt-2">
                @for($step = 0; $step < 3; $step++)
                    <select data-expense-category-field="approval_flow" class="form-select form-select-sm">
                        <option value="">No step</option>
                        @foreach($approvalRoleOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @if($step < 2)<span class="tf-approval-arrow">→</span>@endif
                @endfor
            </div>
        </td>
        <td>
            <input data-expense-category-field="receipt_required_hidden" type="hidden" value="0">
            <label class="form-check form-switch mb-0">
                <input data-expense-category-field="receipt_required" class="form-check-input" type="checkbox" value="1">
                <span class="form-check-label">Required</span>
            </label>
        </td>
        <td class="text-end"><button type="button" class="btn btn-icon expense-category-remove" aria-label="Remove category">x</button></td>
    </tr>
</template>

<template id="maintenance-checklist-row-template">
    <tr>
        <td><input data-checklist-field="name" class="form-control" placeholder="Major service"></td>
        <td><input data-checklist-field="description" class="form-control" placeholder="Used for scheduled service"></td>
        <td>
            <textarea data-checklist-field="items" class="form-control" rows="4" placeholder="Engine&#10;Brakes&#10;Tyres"></textarea>
            <div class="form-hint">Put one checklist item per line.</div>
        </td>
        <td class="text-end"><button type="button" class="btn btn-icon checklist-row-remove" aria-label="Remove checklist">x</button></td>
    </tr>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.getElementById('company-routes-body');
    const addButton = document.getElementById('add-company-route');
    const template = document.getElementById('company-route-row-template');
    const categoryBody = document.getElementById('expense-categories-body');
    const addCategoryButton = document.getElementById('add-expense-category');
    const categoryTemplate = document.getElementById('expense-category-row-template');
    const checklistBody = document.getElementById('maintenance-checklists-body');
    const addChecklistButton = document.getElementById('add-maintenance-checklist');
    const checklistTemplate = document.getElementById('maintenance-checklist-row-template');
    const logoInput = document.getElementById('company-logo-input');
    const logoPreview = document.getElementById('company-logo-preview');
    const stationList = document.getElementById('operating-stations-list');
    const stationAddButton = document.getElementById('station-modal-add');
    const stationModalElement = document.getElementById('operatingStationModal');
    const stationModal = stationModalElement && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(stationModalElement) : null;

    logoInput?.addEventListener('change', function () {
        const file = logoInput.files?.[0];
        if (!file || !logoPreview) {
            return;
        }

        if (file.size > 2048 * 1024) {
            alert('Logo must be 2 MB or smaller.');
            logoInput.value = '';
            return;
        }

        const image = new Image();
        image.onload = function () {
            if (image.width < 120 || image.height < 120 || image.width > 1600 || image.height > 1600) {
                alert('Logo dimensions must be between 120x120 and 1600x1600 pixels.');
                logoInput.value = '';
                URL.revokeObjectURL(image.src);
                return;
            }

            logoPreview.src = image.src;
        };
        image.src = URL.createObjectURL(file);
    });

    function wireNames(row, index) {
        row.querySelectorAll('[data-route-field]').forEach((input) => {
            input.name = `routes[${index}][${input.dataset.routeField}]`;
        });
    }

    function refreshNames() {
        body.querySelectorAll('tr').forEach((row, index) => {
            row.querySelectorAll('input[name^="routes["], textarea[name^="routes["]').forEach((input) => {
                const match = input.name.match(/\]\[(.+)\]$/);
                if (match) {
                    input.name = `routes[${index}][${match[1]}]`;
                }
            });
        });
    }

    addButton?.addEventListener('click', function () {
        const row = template.content.firstElementChild.cloneNode(true);
        wireNames(row, body.querySelectorAll('tr').length);
        body.appendChild(row);
        row.querySelector('input')?.focus();
    });

    body?.addEventListener('click', function (event) {
        if (!event.target.closest('.route-row-remove')) {
            return;
        }

        const rows = body.querySelectorAll('tr');
        if (rows.length === 1) {
            rows[0].querySelectorAll('input, textarea').forEach((input) => input.value = '');
            return;
        }

        event.target.closest('tr')?.remove();
        refreshNames();
    });

    function wireExpenseCategoryNames(row, index) {
        row.querySelectorAll('[data-expense-category-field]').forEach((input) => {
            let field = input.dataset.expenseCategoryField;
            if (field === 'receipt_required_hidden') {
                field = 'receipt_required';
            }
            if (field === 'approval_flow_enabled_hidden') {
                field = 'approval_flow_enabled';
            }
            input.name = field === 'approval_flow'
                ? `expense_categories[${index}][approval_flow][]`
                : `expense_categories[${index}][${field}]`;
        });
    }

    function refreshExpenseCategoryNames() {
        categoryBody?.querySelectorAll('tr').forEach((row, index) => {
            row.querySelectorAll('input[name^="expense_categories["], select[name^="expense_categories["]').forEach((input) => {
                const match = input.name.match(/\]\[(.+)\]$/);
                const arrayMatch = input.name.match(/\]\[(.+)\]\[\]$/);
                if (arrayMatch) {
                    input.name = `expense_categories[${index}][${arrayMatch[1]}][]`;
                } else if (match) {
                    input.name = `expense_categories[${index}][${match[1]}]`;
                }
            });
        });
    }

    addCategoryButton?.addEventListener('click', function () {
        const row = categoryTemplate.content.firstElementChild.cloneNode(true);
        wireExpenseCategoryNames(row, categoryBody.querySelectorAll('tr').length);
        categoryBody.appendChild(row);
        row.querySelector('input')?.focus();
    });

    categoryBody?.addEventListener('click', function (event) {
        if (!event.target.closest('.expense-category-remove')) {
            return;
        }

        const rows = categoryBody.querySelectorAll('tr');
        if (rows.length === 1) {
            rows[0].querySelectorAll('input, select').forEach((input) => {
                if (input.type === 'checkbox') {
                    input.checked = false;
                } else if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                } else {
                    input.value = input.type === 'hidden' ? '0' : '';
                }
            });
            return;
        }

        event.target.closest('tr')?.remove();
        refreshExpenseCategoryNames();
    });

    function wireChecklistNames(row, index) {
        row.querySelectorAll('[data-checklist-field]').forEach((input) => {
            input.name = `checklists[${index}][${input.dataset.checklistField}]`;
        });
    }

    function refreshChecklistNames() {
        checklistBody?.querySelectorAll('tr').forEach((row, index) => {
            row.querySelectorAll('input[name^="checklists["], textarea[name^="checklists["]').forEach((input) => {
                const match = input.name.match(/\]\[(.+)\]$/);
                if (match) {
                    input.name = `checklists[${index}][${match[1]}]`;
                }
            });
        });
    }

    addChecklistButton?.addEventListener('click', function () {
        const row = checklistTemplate.content.firstElementChild.cloneNode(true);
        wireChecklistNames(row, checklistBody.querySelectorAll('tr').length);
        checklistBody.appendChild(row);
        row.querySelector('input')?.focus();
    });

    checklistBody?.addEventListener('click', function (event) {
        if (!event.target.closest('.checklist-row-remove')) {
            return;
        }

        const rows = checklistBody.querySelectorAll('tr');
        if (rows.length === 1) {
            rows[0].querySelectorAll('input, textarea').forEach((input) => input.value = '');
            return;
        }

        event.target.closest('tr')?.remove();
        refreshChecklistNames();
    });

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[character]));
    }

    function refreshStationNames() {
        stationList?.querySelectorAll('[data-station-card]').forEach((card, index) => {
            card.querySelectorAll('[data-station-field]').forEach((input) => {
                input.name = `stations[${index}][${input.dataset.stationField}]`;
            });
        });
    }

    function addStationCard(station) {
        stationList?.querySelector('[data-station-empty]')?.remove();

        const index = stationList?.querySelectorAll('[data-station-card]').length ?? 0;
        const active = station.is_active ? '1' : '0';
        const activeLabel = station.is_active ? 'Active' : 'Inactive';
        const activeTone = station.is_active ? 'success' : 'secondary';
        const meta = `${station.code || 'No code'}${station.city ? ' · ' + station.city : ''}`;

        stationList?.insertAdjacentHTML('beforeend', `
            <div class="col-md-6 col-xl-4" data-station-card>
                <div class="card card-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div>
                                <div class="fw-semibold">${escapeHtml(station.name)}</div>
                                <div class="text-secondary small">${escapeHtml(meta)}</div>
                                ${station.phone ? `<div class="text-secondary small">${escapeHtml(station.phone)}</div>` : ''}
                            </div>
                            <span class="badge bg-${activeTone}-lt">${activeLabel}</span>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            <button type="button" class="btn btn-sm" data-station-remove>Remove</button>
                        </div>
                        <div data-station-inputs>
                            <input type="hidden" name="stations[${index}][name]" value="${escapeHtml(station.name)}" data-station-field="name">
                            <input type="hidden" name="stations[${index}][code]" value="${escapeHtml(station.code)}" data-station-field="code">
                            <input type="hidden" name="stations[${index}][city]" value="${escapeHtml(station.city)}" data-station-field="city">
                            <input type="hidden" name="stations[${index}][phone]" value="${escapeHtml(station.phone)}" data-station-field="phone">
                            <input type="hidden" name="stations[${index}][is_active]" value="${active}" data-station-field="is_active">
                        </div>
                    </div>
                </div>
            </div>
        `);
    }

    stationAddButton?.addEventListener('click', function () {
        const name = document.getElementById('station-modal-name')?.value.trim();
        if (!name) {
            document.getElementById('station-modal-name')?.focus();
            return;
        }

        addStationCard({
            name,
            code: document.getElementById('station-modal-code')?.value.trim() || name.slice(0, 6).toUpperCase(),
            city: document.getElementById('station-modal-city')?.value.trim() || '',
            phone: document.getElementById('station-modal-phone')?.value.trim() || '',
            is_active: document.getElementById('station-modal-active')?.checked ?? true,
        });

        stationModalElement?.querySelectorAll('input').forEach((input) => {
            if (input.type === 'checkbox') {
                input.checked = true;
            } else {
                input.value = '';
            }
        });
        stationModal?.hide();
    });

    stationList?.addEventListener('click', function (event) {
        if (!event.target.closest('[data-station-remove]')) {
            return;
        }

        event.target.closest('[data-station-card]')?.remove();
        refreshStationNames();

        if (!stationList.querySelector('[data-station-card]')) {
            stationList.insertAdjacentHTML('beforeend', `
                <div class="col-12" data-station-empty>
                    <div class="empty">
                        <div class="empty-icon"><i class="ti ti-building-warehouse"></i></div>
                        <p class="empty-title">No operating stations yet</p>
                        <p class="empty-subtitle text-secondary">Add stations like Dar, Arusha or Mwanza to assign users and filter reports.</p>
                    </div>
                </div>
            `);
        }
    });
});
</script>
@endpush

@push('page-styles')
<style>
.tf-approval-flow {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(0, 1fr);
    align-items: center;
    gap: .35rem;
}
.tf-approval-flow-sm {
    min-width: 360px;
}
.tf-approval-arrow {
    color: var(--tblr-secondary);
    font-weight: 700;
    text-align: center;
}
@media (max-width: 768px) {
    .tf-approval-flow,
    .tf-approval-flow-sm {
        grid-template-columns: 1fr;
        min-width: 0;
    }
    .tf-approval-arrow {
        display: none;
    }
}
</style>
@endpush

@push('page-styles')
<style>
    .tf-toggle-card {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        padding-left: 1rem !important;
    }

    .tf-toggle-card .form-check-input {
        flex: 0 0 auto;
        margin-left: 0;
        margin-top: .2rem;
    }

    .tf-toggle-card .tf-toggle-copy {
        display: block;
        min-width: 0;
    }
</style>
@endpush

@extends('layouts.tabler')

@section('title', 'Workshop & Spare Parts')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet lifecycle</div>
                <h2 class="page-title">Workshop & Spare Parts</h2>
                <div class="text-secondary">Parts, purchases, workshop requests, installs, and duplicate purchase control.</div>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary d-none d-sm-inline-block" type="button" data-bs-toggle="offcanvas" data-bs-target="#actionPanel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5l0 14M5 12l14 0"/></svg>
                    New action
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <a class="btn-close" data-bs-dismiss="alert"></a>
            </div>
        @endif

        @if(session('duplicate_warning'))
            <div class="alert alert-warning alert-dismissible" role="alert">
                <div class="d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <div>
                        <h4 class="alert-title">Duplicate purchase warning</h4>
                        <div class="text-secondary">{{ session('duplicate_warning')['message'] }}</div>
                        <div class="text-secondary">Part: {{ session('duplicate_warning')['part'] }} · Recent records: {{ session('duplicate_warning')['count'] }}</div>
                    </div>
                </div>
                <a class="btn-close" data-bs-dismiss="alert"></a>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-title">Please review the workshop form details</h4>
                <ul class="mb-0 text-secondary">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Stat cards double as quick filters into the catalog table below --}}
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.workshop.index') }}#workbench-stock" class="card card-sm card-link" data-workshop-tab="#workbench-stock">
                    <div class="card-body">
                        <div class="subheader">Parts in catalog</div>
                        <div class="h1 mb-0 mt-1">{{ number_format($parts->total()) }}</div>
                        <div class="text-secondary">Master records</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.workshop.index', ['low_stock' => 1]) }}#workbench-stock" class="card card-sm card-link {{ request('low_stock') ? 'border-warning' : '' }}">
                    <div class="card-body">
                        <div class="subheader text-warning">Low stock</div>
                        <div class="h1 mb-0 mt-1 text-warning">{{ $lowStock->count() }}</div>
                        <div class="text-secondary">At or below reorder level</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="#workbench-requests" class="card card-sm card-link" data-workshop-tab="#workbench-requests">
                    <div class="card-body">
                        <div class="subheader">Open requests</div>
                        <div class="h1 mb-0 mt-1">{{ $requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count() }}</div>
                        <div class="text-secondary">Need approval or install</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="#workbench-movements" class="card card-sm card-link" data-workshop-tab="#workbench-movements">
                    <div class="card-body">
                        <div class="subheader">Recent movements</div>
                        <div class="h1 mb-0 mt-1">{{ $movements->count() }}</div>
                        <div class="text-secondary">Purchases and installs</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row row-cards">
            {{-- LEFT: priority queue first — approvals, then catalog, then history --}}
            <div class="col-lg-8">

                @php $pendingRequests = $requests->where('status', 'pending'); @endphp

                <div class="card mb-3">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#workbench-overview" class="nav-link active" data-bs-toggle="tab">Workbench</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-stock" class="nav-link" data-bs-toggle="tab">Stock</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-requests" class="nav-link" data-bs-toggle="tab">Requests</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-po" class="nav-link" data-bs-toggle="tab">Purchase orders</a>
                            </li>
                            <li class="nav-item">
                                <a href="#workbench-movements" class="nav-link" data-bs-toggle="tab">Movements</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body py-2">
                        <div class="text-secondary small">Use the workbench for urgent work. Open a tab only when you need the full list, search, or history.</div>
                    </div>
                </div>

                <div class="tab-content">
                    <div class="tab-pane active show" id="workbench-overview">

                {{-- Requests needing approval — promoted above the catalog, list-based for fast scanning --}}
                <div class="card mb-3" id="requests-needing-approval">
                    <div class="card-header">
                        <h3 class="card-title">Needs your approval</h3>
                        <div class="card-actions">
                            <span class="badge bg-warning-lt">{{ $pendingRequests->count() }} pending</span>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($pendingRequests as $request)
                            @php $firstItem = $request->items->first(); @endphp
                            @php $requestSummary = $request->items->isNotEmpty() ? $request->items->map(fn($item) => ($item->part?->name ?? 'Part').' x '.$item->quantity_requested)->join(', ') : ($request->description ?: 'Vehicle repair request'); @endphp
                            <div class="list-group-item border-start border-3 border-{{ $request->urgency === 'critical' ? 'danger' : ($request->urgency === 'high' ? 'orange' : ($request->urgency === 'medium' ? 'warning' : 'success')) }}">
                                <div class="row align-items-center g-2">
                                    <div class="col-auto">
                                        <span class="badge bg-{{ $request->urgency === 'critical' ? 'danger' : ($request->urgency === 'high' ? 'orange' : ($request->urgency === 'medium' ? 'warning' : 'success')) }}-lt">{{ ucfirst($request->urgency) }}</span>
                                    </div>
                                    <div class="col">
                                        <div class="fw-semibold">{{ $request->request_number }} — {{ $request->vehicle?->registration_number }}</div>
                                        <div class="text-secondary">
                                            {{ $requestSummary }} ·
                                            {{ $request->maintenanceLog?->service_type ? ucwords(str_replace('_',' ',$request->maintenanceLog->service_type)) : 'No work order linked' }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="btn-list flex-nowrap">
                                            <form method="POST" action="{{ route('owner.workshop.requests.approve', $request) }}" class="d-flex gap-1">
                                                @csrf
                                                <input type="number" min="1" name="quantity_approved" value="{{ $firstItem?->quantity_requested ?? 1 }}" class="form-control form-control-sm" style="width:70px">
                                                <button class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                            <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#reject-{{ $request->id }}">Reject</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="collapse mt-2" id="reject-{{ $request->id }}">
                                    <form method="POST" action="{{ route('owner.workshop.requests.reject', $request) }}" class="d-flex gap-2">
                                        @csrf
                                        <input name="approval_notes" class="form-control form-control-sm" placeholder="Reason for rejection" required>
                                        <button class="btn btn-sm btn-danger">Confirm reject</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item text-center text-secondary py-4">No requests waiting on approval.</div>
                        @endforelse
                    </div>
                    @if($requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count() > $pendingRequests->count())
                        <div class="card-footer text-center">
                            <a href="#workbench-requests" class="text-secondary" data-workshop-tab="#workbench-requests">View all open requests ({{ $requests->whereIn('status', ['pending','approved','purchasing','purchased'])->count() }}) →</a>
                        </div>
                    @endif
                </div>

                <div class="row row-cards mb-3">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="subheader">Stock watch</div>
                                <div class="h2 mb-2">{{ $lowStock->count() }} low stock items</div>
                                <div class="text-secondary mb-3">Only the top low-stock parts are shown here. Use Stock for the full searchable catalog.</div>
                                <div class="list-group list-group-flush">
                                    @forelse($lowStock->take(4) as $part)
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between gap-2">
                                                <div>
                                                    <div class="fw-semibold">{{ $part->name }}</div>
                                                    <div class="text-secondary">{{ $part->part_number }}</div>
                                                </div>
                                                <span class="badge bg-warning-lt align-self-start">{{ $part->current_stock }} left</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-secondary">No low stock items right now.</div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#workbench-stock" data-workshop-tab="#workbench-stock">Open stock catalog</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="subheader">Procurement</div>
                                <div class="h2 mb-2">{{ $purchaseOrders->whereIn('status', ['requested','approved','sent','partially_received'])->count() }} open POs</div>
                                <div class="text-secondary mb-3">Purchase order history stays separate from the daily approval queue.</div>
                                <div class="list-group list-group-flush">
                                    @forelse($purchaseOrders->take(4) as $order)
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between gap-2">
                                                <div>
                                                    <div class="fw-semibold">{{ $order->po_number ?: 'Pending approval' }}</div>
                                                    <div class="text-secondary">{{ $order->supplier_name }}</div>
                                                </div>
                                                <span class="badge bg-{{ $order->status_badge }}-lt align-self-start">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-secondary">No purchase orders yet.</div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#workbench-po" data-workshop-tab="#workbench-po">Open purchase orders</a>
                            </div>
                        </div>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-po">

                <div class="card mb-3" id="purchase-orders">
                    <div class="card-header">
                        <h3 class="card-title">Purchase orders</h3>
                        <div class="card-actions">
                            <span class="badge bg-{{ ($procurement['po_approval_required'] ?? false) ? 'orange' : 'green' }}-lt">
                                {{ ($procurement['po_approval_required'] ?? false) ? 'Approval required' : 'Auto-approved by default' }}
                            </span>
                            <span class="badge bg-blue-lt">{{ $purchaseOrders->whereIn('status', ['requested','approved','sent','partially_received'])->count() }} open</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>PO</th><th>Supplier</th><th>Items</th><th>Status</th><th class="text-end">Total</th><th class="w-1">Action</th></tr></thead>
                            <tbody>
                                @forelse($purchaseOrders as $order)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $order->po_number ?: 'Pending approval' }}</div>
                                            <div class="text-secondary">{{ $order->created_at->format('M d, Y') }} @if($order->workshopRequest) · {{ $order->workshopRequest->request_number }} @endif</div>
                                            @if($workshopUsesOperationLocation)
                                                <div class="text-secondary small">{{ $order->operation_location ?: 'No operation location' }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $order->supplier_name }}<div class="text-secondary">{{ $order->supplier_contact }}</div></td>
                                        <td>
                                            {{ $order->items->take(2)->map(fn ($item) => $item->item_name.' x '.$item->quantity_ordered)->join(', ') }}
                                            @if($order->items->count() > 2)<div class="text-secondary">+{{ $order->items->count() - 2 }} more</div>@endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $order->status_badge }}-lt">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span>
                                            @if($order->status === 'requested')
                                                <div class="small text-secondary mt-1">Waiting for {{ $order->current_approval_step_label }}</div>
                                                <div class="small text-secondary">{{ $order->approval_flow_label }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                @if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true))
                                                    <button class="btn btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#edit-po-{{ $order->id }}">Edit</button>
                                                @endif
                                                @if($order->status === 'requested')
                                                    <form method="POST" action="{{ route('owner.workshop.purchase-orders.approve', $order) }}">
                                                        @csrf
                                                        <button class="btn btn-sm btn-success">Approve</button>
                                                    </form>
                                                @endif
                                                @if(in_array($order->status, ['approved','sent','partially_received'], true))
                                                    <a href="{{ route('owner.workshop.purchase-orders.print', $order) }}" target="_blank" class="btn btn-sm">Print</a>
                                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#receive-po-{{ $order->id }}">Receive</button>
                                                @endif
                                                @if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true))
                                                    <form method="POST" action="{{ route('owner.workshop.purchase-orders.cancel', $order) }}" onsubmit="return confirm('Cancel this purchase order?')">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-warning">Cancel</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('owner.workshop.purchase-orders.destroy', $order) }}" onsubmit="return confirm('Delete this purchase order permanently?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @if(!$order->items->contains(fn ($item) => $item->quantity_received > 0) && in_array($order->status, ['requested','approved'], true))
                                        <tr class="collapse" id="edit-po-{{ $order->id }}">
                                            <td colspan="6" class="bg-muted-lt">
                                                <form method="POST" action="{{ route('owner.workshop.purchase-orders.update', $order) }}" class="row g-2 align-items-end">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="col-md-3">
                                                        <label class="form-label">Supplier</label>
                                                        <input name="supplier_name" value="{{ $order->supplier_name }}" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Contact</label>
                                                        <input name="supplier_contact" value="{{ $order->supplier_contact }}" class="form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Address</label>
                                                        <input name="supplier_address" value="{{ $order->supplier_address }}" class="form-control">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Tax rate %</label>
                                                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ $order->tax_rate }}" class="form-control">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <label class="form-label">Delivery</label>
                                                        <input type="date" name="expected_delivery_date" value="{{ $order->expected_delivery_date?->format('Y-m-d') }}" class="form-control">
                                                    </div>
                                                    @if($workshopUsesOperationLocation)
                                                        <div class="col-md-3">
                                                            <label class="form-label">Operation location</label>
                                                            <select name="operation_location" class="form-select">
                                                                @foreach($operationLocations as $location)
                                                                    <option value="{{ $location }}" @selected(($order->operation_location ?: $defaultOperationLocation) === $location)>{{ $location }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead><tr><th>Catalog part</th><th>Custom name</th><th>Part no.</th><th>Category</th><th>Qty</th><th>Unit</th><th>Notes</th></tr></thead>
                                                                <tbody>
                                                                    @foreach($order->items as $lineIndex => $item)
                                                                        <tr>
                                                                            <td>
                                                                                <select name="items[{{ $lineIndex }}][spare_part_id]" class="form-select">
                                                                                    <option value="">Custom</option>
                                                                                    @foreach($allParts as $part)
                                                                                        <option value="{{ $part->id }}" @selected($item->spare_part_id === $part->id)>{{ $part->part_number }} · {{ $part->name }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                            <td><input name="items[{{ $lineIndex }}][item_name]" value="{{ $item->item_name }}" class="form-control"></td>
                                                                            <td><input name="items[{{ $lineIndex }}][part_number]" value="{{ $item->part_number }}" class="form-control"></td>
                                                                            <td>
                                                                                <select name="items[{{ $lineIndex }}][category]" class="form-select">
                                                                                    @foreach($categories as $category)
                                                                                        <option value="{{ $category }}" @selected($category === 'other')>{{ ucwords(str_replace('_',' ',$category)) }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </td>
                                                                            <td><input type="number" min="1" name="items[{{ $lineIndex }}][quantity_ordered]" value="{{ $item->quantity_ordered }}" class="form-control"></td>
                                                                            <td><input type="number" step="0.01" min="0" name="items[{{ $lineIndex }}][unit_cost]" value="{{ $item->unit_cost }}" class="form-control"></td>
                                                                            <td><input name="items[{{ $lineIndex }}][notes]" value="{{ $item->notes }}" class="form-control"></td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6"><label class="form-label">Terms</label><input name="terms" value="{{ $order->terms }}" class="form-control"></div>
                                                    <div class="col-md-4"><label class="form-label">Notes</label><input name="notes" value="{{ $order->notes }}" class="form-control"></div>
                                                    <div class="col-md-2"><button class="btn btn-primary w-100">Save PO</button></div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
                                    @if(in_array($order->status, ['approved','sent','partially_received'], true))
                                        <tr class="collapse" id="receive-po-{{ $order->id }}">
                                            <td colspan="6" class="bg-muted-lt">
                                                <form method="POST" action="{{ route('owner.workshop.purchase-orders.receive', $order) }}" class="row g-2 align-items-end">
                                                    @csrf
                                                    @foreach($order->items as $item)
                                                        <div class="col-md-3">
                                                            <label class="form-label">{{ $item->item_name }}</label>
                                                            <input type="number" min="0" max="{{ $item->pending_quantity }}" name="received[{{ $item->id }}]" value="{{ $item->pending_quantity }}" class="form-control">
                                                            <div class="form-hint">Pending {{ $item->pending_quantity }}</div>
                                                        </div>
                                                    @endforeach
                                                    <div class="col-md-3"><label class="form-label">GRN / supplier ref</label><input name="reference_number" class="form-control"></div>
                                                    <div class="col-md-4"><label class="form-label">Notes</label><input name="notes" class="form-control"></div>
                                                    <div class="col-md-2"><button class="btn btn-primary w-100">Receive goods</button></div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No purchase orders yet. Create one from the action panel.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-stock">

                {{-- Spare Parts Stock --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Spare Parts Stock</h3>
                    </div>
                    <div class="card-body border-bottom">
                        <form class="row g-2">
                            <div class="col-md">
                                <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Part number, name, brand">
                            </div>
                            <div class="col-md-3">
                                <select name="category" class="form-select">
                                    <option value="">All categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" @selected(request('category')===$category)>{{ ucwords(str_replace('_',' ',$category)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if(request('low_stock'))
                                <input type="hidden" name="low_stock" value="1">
                            @endif
                            <div class="col-auto">
                                <button class="btn">Filter</button>
                            </div>
                        </form>
                        @if(request('low_stock'))
                            <div class="mt-2">
                                <a href="{{ route('owner.workshop.index', request()->except('low_stock')) }}" class="badge bg-warning-lt text-decoration-none">
                                    Filter: Low stock ✕
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Part</th><th>Category</th><th>Stock</th><th>Unit cost</th><th>Supplier</th><th></th></tr></thead>
                            <tbody>
                                @forelse($parts as $part)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $part->name }}</div>
                                            <div class="text-secondary">{{ $part->part_number }} @if($part->brand)· {{ $part->brand }}@endif</div>
                                        </td>
                                        <td>{{ ucwords(str_replace('_',' ',$part->category)) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $part->is_low_stock ? 'warning' : 'success' }}-lt">{{ $part->current_stock }}</span>
                                            <div class="text-secondary">Reorder {{ $part->reorder_level }}</div>
                                        </td>
                                        <td>{{ number_format((float)$part->unit_cost, 2) }}</td>
                                        <td>
                                            {{ $part->supplier_name ?: 'Not set' }}
                                            <div class="text-secondary">{{ $part->supplier_contact }}</div>
                                        </td>
                                        <td>
                                            @if($part->is_low_stock)
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#actionPanel" data-prefill-part="{{ $part->id }}">Order</button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No spare parts yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($parts->hasPages())
                        <div class="card-footer">{{ $parts->links() }}</div>
                    @endif
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-requests">

                {{-- All workshop requests (history, including installed/rejected) --}}
                <div class="card mb-3" id="all-requests">
                    <div class="card-header"><h3 class="card-title">All Workshop Requests</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table">
                            <thead><tr><th>Request</th><th>Vehicle</th><th>Status</th><th>Notes</th></tr></thead>
                            <tbody>
                                @forelse($requests as $request)
                                    @php $requestSummary = $request->items->isNotEmpty() ? $request->items->map(fn($item) => ($item->part?->name ?? 'Part').' x '.$item->quantity_requested)->join(', ') : ($request->description ?: 'Vehicle repair request'); @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $request->request_number }}</div>
                                            <div class="text-secondary">{{ $requestSummary }} · {{ ucfirst($request->urgency) }}</div>
                                            @if($workshopUsesOperationLocation)
                                                <div class="text-secondary small">{{ $request->operation_location ?: 'No operation location' }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $request->vehicle?->registration_number }}
                                            <div class="text-secondary">{{ $request->maintenanceLog?->service_type ? ucwords(str_replace('_',' ',$request->maintenanceLog->service_type)) : 'No work order linked' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $request->status === 'installed' ? 'success' : ($request->status === 'rejected' ? 'danger' : ($request->status === 'purchasing' ? 'warning' : 'blue')) }}-lt">
                                                {{ ucwords(str_replace('_',' ',$request->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-secondary">{{ $request->approval_notes ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No workshop requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                    <div class="tab-pane" id="workbench-movements">

                {{-- Recent Stock Movements --}}
                <div class="card" id="recent-movements">
                    <div class="card-header"><h3 class="card-title">Recent Stock Movements</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter">
                            <thead><tr><th>Movement</th><th>Vehicle</th><th>Qty</th><th>Cost</th><th>Date</th></tr></thead>
                            <tbody>
                                @forelse($movements as $movement)
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $movement->movement_type === 'purchase' ? 'blue' : 'green' }}-lt me-2">{{ ucwords($movement->movement_type) }}</span>
                                            <span class="fw-semibold">{{ $movement->part?->name }}</span>
                                            <div class="text-secondary">{{ $movement->reference_number ?: $movement->notes }}</div>
                                            @if($workshopUsesOperationLocation)
                                                <div class="text-secondary small">{{ $movement->operation_location ?: 'No operation location' }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $movement->vehicle?->registration_number ?: 'Stock only' }}</td>
                                        <td>{{ $movement->quantity }}</td>
                                        <td>{{ number_format((float)$movement->total_cost, 2) }}</td>
                                        <td>{{ $movement->created_at->format('M d, H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No stock movement yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                    </div>
                </div>

            </div>

            {{-- RIGHT: single tabbed actions card instead of four stacked forms --}}
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:1rem">
                    <div class="card-header"><h3 class="card-title">Take an action</h3></div>
                    <ul class="nav nav-tabs px-2 pt-2" data-bs-toggle="tabs">
                        <li class="nav-item"><a href="#tab-request" class="nav-link active" data-bs-toggle="tab">Request</a></li>
                        <li class="nav-item"><a href="#tab-po" class="nav-link" data-bs-toggle="tab">PO</a></li>
                        <li class="nav-item"><a href="#tab-install" class="nav-link" data-bs-toggle="tab">Install</a></li>
                        <li class="nav-item"><a href="#tab-newpart" class="nav-link" data-bs-toggle="tab">New part</a></li>
                    </ul>
                    <div class="tab-content">

                        {{-- INSTALL --}}
                        <div class="tab-pane" id="tab-install">
                            <form method="POST" action="{{ route('owner.workshop.install') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Install only after a request is approved or goods are received. This keeps request, stock, vehicle and work order linked.</div>

                                    <label class="form-label required">Approved or received request item</label>
                                    <select name="workshop_request_item_id" class="form-select mb-2" required>
                                        <option value="">Select request item</option>
                                        @foreach($requests->whereIn('status',['approved','purchased']) as $request)
                                            @foreach($request->items->whereIn('status', ['approved','purchased']) as $item)
                                                @php($installable = max(0, (int)($item->quantity_purchased ?: $item->quantity_approved) - (int)$item->quantity_installed))
                                                @if($installable > 0)
                                                    <option value="{{ $item->id }}">{{ $request->request_number }} · {{ $request->vehicle?->registration_number }} · {{ $item->part?->name }} · ready {{ $installable }}</option>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </select>
                                    <div class="form-hint mb-2">Pending requests and purchase-required items will not appear here.</div>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Quantity</label>
                                            <input type="number" min="1" name="quantity" value="1" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Odometer</label>
                                            <input type="number" step="0.01" min="0" name="installation_odometer" class="form-control">
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Installed by</label>
                                    <select name="installed_by" class="form-select mb-2">
                                        <option value="">Current user</option>
                                        @foreach($mechanics as $mechanic)
                                            <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
                                        @endforeach
                                    </select>

                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-success">Install &amp; deduct stock</button>
                                </div>
                            </form>
                        </div>

                        {{-- REQUEST --}}
                        <div class="tab-pane active show" id="tab-request">
                            <form method="POST" action="{{ route('owner.workshop.requests.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Sends a part request for owner approval.</div>

                                    <label class="form-label required">Vehicle</label>
                                    <select name="vehicle_id" class="form-select mb-2" required>
                                        <option value="">Select vehicle</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }}</option>
                                        @endforeach
                                    </select>

                                    @if($workshopUsesOperationLocation)
                                        <label class="form-label">Operation location</label>
                                        <select name="operation_location" class="form-select mb-2">
                                            @foreach($operationLocations as $location)
                                                <option value="{{ $location }}" @selected($defaultOperationLocation === $location)>{{ $location }}</option>
                                            @endforeach
                                        </select>
                                    @endif

                                    <label class="form-label">Work order</label>
                                    <select name="maintenance_log_id" class="form-select mb-2">
                                        <option value="">No work order</option>
                                        @foreach($maintenanceLogs as $log)
                                            <option value="{{ $log->id }}">{{ $log->vehicle?->registration_number }} · {{ ucwords(str_replace('_',' ',$log->service_type)) }}</option>
                                        @endforeach
                                    </select>

                                    <label class="form-label required">Part</label>
                                    <select name="spare_part_id" class="form-select mb-2" required>
                                        <option value="">Select part</option>
                                        @foreach($allParts as $part)
                                            <option value="{{ $part->id }}">{{ $part->name }} · stock {{ $part->current_stock }}</option>
                                        @endforeach
                                    </select>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Qty</label>
                                            <input type="number" min="1" name="quantity_requested" value="1" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label required">Urgency</label>
                                            <select name="urgency" class="form-select">
                                                <option value="low">Low</option>
                                                <option value="medium" selected>Medium</option>
                                                <option value="high">High</option>
                                                <option value="critical">Critical</option>
                                            </select>
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Description</label>
                                    <textarea name="description" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Send request</button>
                                </div>
                            </form>
                        </div>

                        {{-- PURCHASE ORDER --}}
                        <div class="tab-pane" id="tab-po">
                            <form method="POST" action="{{ route('owner.workshop.purchase-orders.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">
                                        Creates the supplier purchase order. {{ ($procurement['po_approval_required'] ?? false) ? 'It will wait for approval before use.' : 'It is approved automatically unless you enable PO approval in settings.' }}
                                    </div>

                                    <label class="form-label">Workshop request</label>
                                    <select name="workshop_request_id" class="form-select mb-2">
                                        <option value="">No request link</option>
                                        @foreach($requests->whereIn('status', ['approved','purchasing']) as $request)
                                            <option value="{{ $request->id }}">{{ $request->request_number }} · {{ $request->vehicle?->registration_number }}</option>
                                        @endforeach
                                    </select>

                                    <label class="form-label">Saved supplier</label>
                                    <select name="workshop_supplier_id" class="form-select mb-2" data-supplier-select>
                                        <option value="">New supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                data-name="{{ $supplier->name }}"
                                                data-contact="{{ $supplier->contact ?: $supplier->phone }}"
                                                data-address="{{ $supplier->address }}">
                                                {{ $supplier->name }} @if($supplier->contact) · {{ $supplier->contact }} @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    <label class="form-label required">Supplier</label>
                                    <input name="supplier_name" class="form-control mb-2" placeholder="Supplier name" required data-supplier-name>

                                    <label class="form-label">Supplier contact</label>
                                    <input name="supplier_contact" class="form-control mb-2" placeholder="Phone or email" data-supplier-contact>

                                    <label class="form-label">Supplier address</label>
                                    <input name="supplier_address" class="form-control mb-2" data-supplier-address>

                                    <label class="form-label">Expected delivery</label>
                                    <input type="date" name="expected_delivery_date" class="form-control mb-2">

                                    @if($workshopUsesOperationLocation)
                                        <label class="form-label">Operation location</label>
                                        <select name="operation_location" class="form-select mb-2">
                                            @foreach($operationLocations as $location)
                                                <option value="{{ $location }}" @selected($defaultOperationLocation === $location)>{{ $location }}</option>
                                            @endforeach
                                        </select>
                                    @endif

                                    <div data-po-lines>
                                        <div class="border rounded p-2 mb-2" data-po-line>
                                            <div class="d-flex align-items-center justify-content-between gap-2">
                                                <div class="subheader mb-2">Line item</div>
                                                <button type="button" class="btn btn-sm btn-ghost-danger d-none" data-remove-po-line>Remove</button>
                                            </div>
                                            <label class="form-label">Part from catalog</label>
                                            <select name="items[0][spare_part_id]" class="form-select mb-2" data-po-field="spare_part_id">
                                                <option value="">Custom item</option>
                                                @foreach($allParts as $part)
                                                    <option value="{{ $part->id }}">{{ $part->part_number }} · {{ $part->name }}</option>
                                                @endforeach
                                            </select>

                                            <label class="form-label">Custom item name</label>
                                            <input name="items[0][item_name]" class="form-control mb-2" placeholder="Use if item is not in catalog" data-po-field="item_name">

                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label">Custom part no.</label>
                                                    <input name="items[0][part_number]" class="form-control" placeholder="Auto if blank" data-po-field="part_number">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Category</label>
                                                    <select name="items[0][category]" class="form-select" data-po-field="category">
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category }}" @selected($category === 'other')>{{ ucwords(str_replace('_',' ',$category)) }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label required">Qty</label>
                                                    <input type="number" min="1" name="items[0][quantity_ordered]" value="1" class="form-control" required data-po-field="quantity_ordered">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label required">Unit price</label>
                                                    <input type="number" step="0.01" min="0" name="items[0][unit_cost]" value="0" class="form-control" required data-po-field="unit_cost">
                                                </div>
                                            </div>

                                            <label class="form-label mt-2">Line notes</label>
                                            <input name="items[0][notes]" class="form-control" data-po-field="notes">
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary w-100 mb-2" data-add-po-line>Add another item</button>

                                    <label class="form-label">Tax / VAT rate (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ auth()->user()->tenant?->settings['finance']['tax_rate'] ?? 0 }}" class="form-control mb-2">
                                    <div class="form-hint mb-2">Example: subtotal 5,000 with 18% tax becomes 5,900 total.</div>

                                    <label class="form-label">Terms</label>
                                    <textarea name="terms" rows="2" class="form-control mb-2" placeholder="Payment terms, delivery instruction"></textarea>

                                    <label class="form-label">Internal notes</label>
                                    <textarea name="notes" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Create PO request</button>
                                </div>
                            </form>
                        </div>

                        {{-- NEW PART --}}
                        <div class="tab-pane" id="tab-newpart">
                            <form method="POST" action="{{ route('owner.workshop.parts.store') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-2 text-secondary small">Creates a new catalog entry. Use Purchase to add stock afterward.</div>

                                    <label class="form-label required">Part number</label>
                                    <input name="part_number" class="form-control mb-2" value="{{ old('part_number') }}" required>

                                    <label class="form-label required">Name</label>
                                    <input name="name" class="form-control mb-2" value="{{ old('name') }}" required>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Category</label>
                                            <select name="category" class="form-select">
                                                @foreach($categories as $category)
                                                    <option value="{{ $category }}" @selected(old('category')===$category)>{{ ucwords(str_replace('_',' ',$category)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Brand</label>
                                            <input name="brand" class="form-control" value="{{ old('brand') }}">
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Compatible vehicles</label>
                                    <input name="compatible_vehicles" class="form-control mb-2" placeholder="Scania R500, Actros" value="{{ old('compatible_vehicles') }}">

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label required">Opening stock</label>
                                            <input type="number" min="0" name="current_stock" class="form-control" value="{{ old('current_stock', 0) }}" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label required">Reorder level</label>
                                            <input type="number" min="0" name="reorder_level" class="form-control" value="{{ old('reorder_level', 5) }}" required>
                                        </div>
                                    </div>

                                    <label class="form-label mt-2">Unit cost</label>
                                    <input type="number" step="0.01" min="0" name="unit_cost" class="form-control mb-2" value="{{ old('unit_cost', 0) }}">

                                    <label class="form-label">Supplier</label>
                                    <input name="supplier_name" class="form-control mb-2" value="{{ old('supplier_name') }}">

                                    <label class="form-label">Supplier contact</label>
                                    <input name="supplier_contact" class="form-control" value="{{ old('supplier_contact') }}">
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Save part</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Mobile: the sticky sidebar card collapses out of flow below lg, so the "New action" --}}
{{-- button opens the same card content in an offcanvas instead --}}
<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="actionPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Take an action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        {{-- On mobile, point users at the same tabbed card by anchoring the page to it --}}
        <div class="p-3 text-secondary">Use the Request / PO / Install / New part tabs below the requests list.</div>
    </div>
</div>

@push('page-scripts')
<script>
    function openWorkshopTab(target) {
        if (!target) return;
        var tabLink = document.querySelector('a[data-bs-toggle="tab"][href="' + target + '"]');
        if (!tabLink || typeof bootstrap === 'undefined') return;

        bootstrap.Tab.getOrCreateInstance(tabLink).show();
    }

    if (window.location.hash && window.location.hash.indexOf('#workbench-') === 0) {
        openWorkshopTab(window.location.hash);
    }

    document.querySelectorAll('[data-workshop-tab]').forEach(function (link) {
        link.addEventListener('click', function () {
            var target = link.getAttribute('data-workshop-tab');
            openWorkshopTab(target);
            if (target) {
                history.replaceState(null, '', target);
            }
        });
    });

    // Pre-fill the PO tab's part dropdown when "Order" is clicked on a low-stock row.
    document.querySelectorAll('[data-prefill-part]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var partId = btn.getAttribute('data-prefill-part');
            openWorkshopTab('#workbench-po');
            var purchaseTabLink = document.querySelector('a[href="#tab-po"]');
            if (purchaseTabLink) bootstrap.Tab.getOrCreateInstance(purchaseTabLink).show();
            var select = document.querySelector('#tab-po select[data-po-field="spare_part_id"]');
            if (select) select.value = partId;
        });
    });

    var poLines = document.querySelector('[data-po-lines]');
    var addPoLine = document.querySelector('[data-add-po-line]');
    var supplierSelect = document.querySelector('[data-supplier-select]');

    if (supplierSelect) {
        supplierSelect.addEventListener('change', function () {
            var selected = supplierSelect.selectedOptions[0];
            document.querySelector('[data-supplier-name]').value = selected?.dataset.name || '';
            document.querySelector('[data-supplier-contact]').value = selected?.dataset.contact || '';
            document.querySelector('[data-supplier-address]').value = selected?.dataset.address || '';
        });
    }

    function refreshPoLineNames() {
        if (!poLines) return;
        poLines.querySelectorAll('[data-po-line]').forEach(function (line, index) {
            line.querySelectorAll('[data-po-field]').forEach(function (field) {
                field.name = 'items[' + index + '][' + field.getAttribute('data-po-field') + ']';
            });
            var removeButton = line.querySelector('[data-remove-po-line]');
            if (removeButton) removeButton.classList.toggle('d-none', index === 0);
        });
    }

    if (poLines && addPoLine) {
        addPoLine.addEventListener('click', function () {
            var firstLine = poLines.querySelector('[data-po-line]');
            var clone = firstLine.cloneNode(true);
            clone.querySelectorAll('input').forEach(function (input) {
                input.value = input.type === 'number' ? (input.getAttribute('data-po-field') === 'quantity_ordered' ? '1' : '0') : '';
            });
            clone.querySelectorAll('select').forEach(function (select) {
                select.selectedIndex = 0;
                if (select.getAttribute('data-po-field') === 'category') {
                    select.value = 'other';
                }
            });
            clone.querySelector('[data-remove-po-line]')?.addEventListener('click', function () {
                clone.remove();
                refreshPoLineNames();
            });
            poLines.appendChild(clone);
            refreshPoLineNames();
        });

        poLines.querySelectorAll('[data-remove-po-line]').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('[data-po-line]')?.remove();
                refreshPoLineNames();
            });
        });

        refreshPoLineNames();
    }
</script>
@endpush
@endsection

@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1">{{ $title }}</h2>
                <div class="text-muted">Website inquiries, demo requests, pricing leads, and manual sales leads.</div>
            </div>
            <a href="{{ backpack_url('website-leads/create') }}" class="btn btn-primary">Add manual lead</a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <form method="GET" action="{{ backpack_url('website-leads') }}" class="row g-2 align-items-center">
                <div class="col-md-5"><input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, company, email, phone"></div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All statuses</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto"><button class="btn btn-secondary">Filter</button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Lead</th><th>Contact</th><th>Source</th><th>Status</th><th>Message</th><th>Submitted</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse($leads as $lead)
                        @php
                            $statusClass = match ($lead->status) {
                                'closed_deal' => 'success',
                                'qualified' => 'info',
                                'contacted' => 'primary',
                                'lost' => 'danger',
                                default => 'warning',
                            };
                        @endphp
                        <tr>
                            <td><div class="fw-semibold">{{ $lead->name ?: 'Website visitor' }}</div><div class="text-muted small">{{ $lead->company ?: 'No company' }}</div></td>
                            <td><div>{{ $lead->email }}</div><div class="text-muted small">{{ $lead->phone ?: 'No phone' }}</div></td>
                            <td>{{ \Illuminate\Support\Str::headline($lead->source) }}</td>
                            <td><span class="badge badge-{{ $statusClass }}">{{ $statuses[$lead->status] ?? \Illuminate\Support\Str::headline($lead->status) }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($lead->message ?: 'No message', 70) }}</td>
                            <td>{{ $lead->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-right"><a href="{{ backpack_url('website-leads/'.$lead->id) }}" class="btn btn-sm btn-link">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No website leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())<div class="card-footer bg-white">{{ $leads->links() }}</div>@endif
    </div>
@endsection

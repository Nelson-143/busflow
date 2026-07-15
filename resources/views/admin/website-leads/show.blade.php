@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1">{{ $title }}</h2>
                <div class="text-muted">{{ $lead->name ?: 'Website visitor' }} · {{ $lead->email }}</div>
            </div>
            <a href="{{ backpack_url('website-leads') }}" class="btn btn-secondary">Back to leads</a>
        </div>
    </div>
@endsection

@section('content')
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">Please review the highlighted fields.</div>@endif

    @php
        $statusClass = match ($lead->status) {
            'closed_deal' => 'success',
            'qualified' => 'info',
            'contacted' => 'primary',
            'lost' => 'danger',
            default => 'warning',
        };
    @endphp

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="{{ backpack_url('website-leads/'.$lead->id) }}" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                @include('admin.website-leads.partials.form', ['lead' => $lead])
                <div class="card-footer text-right">
                    <button class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h3 class="card-title mb-0">Lead status</h3></div>
                <div class="card-body">
                    <div class="mb-3"><span class="badge badge-{{ $statusClass }}">{{ $statuses[$lead->status] ?? \Illuminate\Support\Str::headline($lead->status) }}</span></div>
                    <form method="POST" action="{{ backpack_url('website-leads/'.$lead->id.'/status') }}">
                        @csrf
                        @method('PATCH')
                        <label class="form-label">Move to</label>
                        <select name="status" class="form-control mb-3">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label class="form-label">Quick note</label>
                        <textarea name="admin_notes" rows="4" class="form-control mb-3">{{ old('admin_notes', $lead->admin_notes) }}</textarea>
                        <button class="btn btn-success w-100">Update status</button>
                    </form>
                    <hr>
                    <div class="small text-muted">Created</div>
                    <div class="mb-2">{{ $lead->created_at?->format('Y-m-d H:i') }}</div>
                    <div class="small text-muted">Contacted</div>
                    <div class="mb-2">{{ $lead->contacted_at?->format('Y-m-d H:i') ?? 'Not yet' }}</div>
                    <div class="small text-muted">Closed</div>
                    <div>{{ $lead->closed_at?->format('Y-m-d H:i') ?? 'Not closed' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

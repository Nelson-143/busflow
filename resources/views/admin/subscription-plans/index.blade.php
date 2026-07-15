@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="mb-1">{{ $title }}</h2>
                <div class="text-muted">Core TruckFlow SaaS plans. Use edit to change pricing, limits, or active state.</div>
            </div>
            <a href="{{ backpack_url('subscription-plan/create') }}" class="btn btn-primary">Add plan</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Plan</th><th>Monthly</th><th>Annual</th><th>Users</th><th>Vehicles</th><th>Status</th><th>Features</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse($plans as $plan)
                        <tr>
                            <td><div class="fw-semibold">{{ $plan->name }}</div><div class="text-muted small">{{ $plan->key }}</div><div class="small">{{ $plan->description }}</div></td>
                            <td>TZS {{ number_format((float) $plan->monthly_price, 2) }}</td>
                            <td>TZS {{ number_format((float) $plan->annual_price, 2) }}</td>
                            <td>{{ $plan->user_limit ?: 'Unlimited' }}</td>
                            <td>{{ $plan->vehicle_limit ?: 'Unlimited' }}</td>
                            <td><span class="badge badge-{{ $plan->is_active ? 'success' : 'secondary' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit(implode(', ', $plan->features ?? []), 60) }}</td>
                            <td class="text-right">
                                <a href="{{ backpack_url('subscription-plan/'.$plan->id.'/show') }}" class="btn btn-sm btn-link">View</a>
                                <a href="{{ backpack_url('subscription-plan/'.$plan->id.'/edit') }}" class="btn btn-sm btn-link">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No plans found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

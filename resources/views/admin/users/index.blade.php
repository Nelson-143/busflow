@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h2>{{ $title }}</h2>
            <a href="{{ route('admin.custom-users.create') }}" class="btn btn-primary">Invite user</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title mb-0">All Platform Users</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Tenant Plan</th>
                        <th>Tenant Subscription</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'Not set' }}</td>
                            <td><span class="badge badge-info">{{ \Illuminate\Support\Str::headline($user->role) }}</span></td>
                            <td>{{ $user->tenant->name ?? 'Platform' }}</td>
                            <td>{{ $user->tenant?->custom_plan_name ?: \Illuminate\Support\Str::headline($user->tenant?->subscription_plan ?? 'No plan') }}</td>
                            <td><span class="badge badge-secondary">{{ $user->tenant?->subscription_status_label ?? 'No tenant' }}</span></td>
                            <td>
                                <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $user->last_login_at?->format('Y-m-d H:i') ?? 'Never' }}</td>
                            <td class="text-right">
                                <a href="{{ url(config('backpack.base.route_prefix').'/custom-users/'.$user->id) }}" class="btn btn-sm btn-link">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

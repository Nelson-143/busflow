@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <h2>{{ $title }}</h2>
    </div>
@endsection

@section('content')
@if($errors->any())
    <div class="alert alert-danger">Please review the highlighted fields.</div>
@endif

<form method="POST" action="{{ route('admin.custom-users.store') }}" class="card border-0 shadow-sm">
    @csrf
    <div class="card-body">
        <div class="form-group">
            <label>Company</label>
            <select name="tenant_id" class="form-control" required>
                <option value="">Select company</option>
                @foreach($tenants as $tenant)
                    <option value="{{ $tenant->id }}" @selected(old('tenant_id') === $tenant->id)>{{ $tenant->name }}</option>
                @endforeach
            </select>
            @error('tenant_id')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Name</label>
            <input name="name" value="{{ old('name') }}" class="form-control" required>
            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input name="phone" value="{{ old('phone') }}" class="form-control">
            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(old('role') === $role)>{{ \Illuminate\Support\Str::headline($role) }}</option>
                @endforeach
            </select>
            @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="card-footer text-right">
        <a href="{{ url(config('backpack.base.route_prefix').'/custom-users') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary">Create & send invite</button>
    </div>
</form>
@endsection

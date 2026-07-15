@extends(backpack_view('blank'))

@section('header')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h2>{{ $title }}</h2>
            <a href="{{ backpack_url('website-leads') }}" class="btn btn-secondary">Back to leads</a>
        </div>
    </div>
@endsection

@section('content')
    @if($errors->any())<div class="alert alert-danger">Please review the highlighted fields.</div>@endif

    <form method="POST" action="{{ backpack_url('website-leads') }}" class="card border-0 shadow-sm">
        @csrf
        @include('admin.website-leads.partials.form', ['lead' => null])
        <div class="card-footer text-right">
            <button class="btn btn-primary">Save lead</button>
        </div>
    </form>
@endsection

@extends(backpack_view('blank'))

@section('content')
@include('admin.system-health.partials.nav')

<div class="card">
    <div class="card-header"><h3 class="card-title">Redis Monitor</h3></div>
    <div class="card-body">
        @if($redis['connected'])
            <div class="alert alert-success">Redis is connected and responding with {{ $redis['ping'] }}.</div>
        @else
            <div class="alert alert-danger">Redis is not reachable. {{ $redis['error'] }}</div>
        @endif

        <div class="row g-3">
            <div class="col-md-3"><div class="text-muted small">Memory used</div><div class="h4">{{ $redis['memory_used'] }}</div></div>
            <div class="col-md-3"><div class="text-muted small">Connected clients</div><div class="h4">{{ $redis['connected_clients'] }}</div></div>
            <div class="col-md-3"><div class="text-muted small">Cache hits</div><div class="h4">{{ number_format((int) $redis['cache_hits']) }}</div></div>
            <div class="col-md-3"><div class="text-muted small">Cache misses</div><div class="h4">{{ number_format((int) $redis['cache_misses']) }}</div></div>
        </div>
    </div>
</div>
@endsection

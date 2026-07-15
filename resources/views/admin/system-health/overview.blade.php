@extends(backpack_view('blank'))

@section('content')
@include('admin.system-health.partials.nav')

<div class="row">
    @foreach([
        ['label' => 'Redis', 'value' => $summary['redis_connected'] ? 'Connected' : 'Offline', 'tone' => $summary['redis_connected'] ? 'success' : 'danger'],
        ['label' => 'Queue driver', 'value' => $summary['queue_connection'], 'tone' => $summary['queue_connection'] === 'sync' ? 'warning' : 'success'],
        ['label' => 'Queued jobs', 'value' => number_format($summary['queue_backlog']), 'tone' => $summary['queue_backlog'] > 100 ? 'warning' : 'primary'],
        ['label' => 'Failed jobs', 'value' => number_format($summary['failed_jobs']), 'tone' => $summary['failed_jobs'] ? 'danger' : 'success'],
        ['label' => 'Database size', 'value' => $summary['database_size'], 'tone' => 'primary'],
        ['label' => 'Old records', 'value' => number_format($summary['old_records']), 'tone' => $summary['old_records'] ? 'warning' : 'success'],
        ['label' => 'Missing indexes', 'value' => number_format($summary['missing_indexes']), 'tone' => $summary['missing_indexes'] ? 'warning' : 'success'],
        ['label' => 'Horizon', 'value' => $summary['horizon_installed'] ? 'Installed' : 'Not installed', 'tone' => $summary['horizon_installed'] ? 'success' : 'secondary'],
    ] as $card)
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">{{ $card['label'] }}</div>
                    <div class="h3 mb-0 text-{{ $card['tone'] }}">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Scaling Services</h3></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted small">Cache driver</div><div class="fw-bold">{{ $summary['cache_driver'] }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Session driver</div><div class="fw-bold">{{ $summary['session_driver'] }}</div></div>
                    <div class="col-md-6"><div class="text-muted small">Queue monitor</div><a href="{{ $summary['horizon_route'] }}" target="_blank" rel="noopener">Open Horizon</a></div>
                    <div class="col-md-6"><div class="text-muted small">Recommended queue</div><div class="fw-bold">redis</div></div>
                </div>
                @unless($summary['horizon_installed'])
                    <div class="alert alert-warning mt-3 mb-0">Laravel Horizon is not installed yet. The menu link is ready, but queue monitoring becomes active after Horizon is installed and configured.</div>
                @endunless
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Immediate Attention</h3></div>
            <div class="list-group list-group-flush">
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ backpack_url('system-health/failed-jobs') }}">
                    <span>Failed jobs</span><span class="badge bg-{{ $summary['failed_jobs'] ? 'danger' : 'success' }}">{{ number_format($summary['failed_jobs']) }}</span>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ backpack_url('system-health/cleanup') }}">
                    <span>Records pending cleanup</span><span class="badge bg-{{ $summary['old_records'] ? 'warning' : 'success' }}">{{ number_format($summary['old_records']) }}</span>
                </a>
                <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ backpack_url('system-health/index-health') }}">
                    <span>Missing expected indexes</span><span class="badge bg-{{ $summary['missing_indexes'] ? 'warning' : 'success' }}">{{ number_format($summary['missing_indexes']) }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

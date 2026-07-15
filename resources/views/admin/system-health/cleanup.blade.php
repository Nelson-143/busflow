@extends(backpack_view('blank'))

@section('content')
@include('admin.system-health.partials.nav')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Cleanup Policies</h3>
        <form method="POST" action="{{ route('admin.system-health.cleanup.run') }}">
            @csrf
            <button class="btn btn-primary" onclick="return confirm('Run cleanup for all retention policies?')">Run all cleanup</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Policy</th>
                    <th>Table</th>
                    <th>Retention</th>
                    <th>Total records</th>
                    <th>Pending cleanup</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($policies as $policy)
                    <tr>
                        <td><div class="fw-bold">{{ $policy['label'] }}</div><div class="text-muted small">Date column: {{ $policy['date_column'] }}</div></td>
                        <td>{{ $policy['table'] }} @unless($policy['exists'])<span class="badge bg-secondary ms-1">missing</span>@endunless</td>
                        <td>{{ $policy['days'] }} days</td>
                        <td>{{ number_format($policy['total_records']) }}</td>
                        <td><span class="badge bg-{{ $policy['pending_cleanup'] ? 'warning' : 'success' }}">{{ number_format($policy['pending_cleanup']) }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.system-health.cleanup.run', $policy['table']) }}">
                                @csrf
                                <button class="btn btn-sm" @disabled(!$policy['exists'] || !$policy['pending_cleanup'])>Clean</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

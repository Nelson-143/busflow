@extends(backpack_view('blank'))

@section('content')
@include('admin.system-health.partials.nav')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">DB Index Health</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-0">This checks the indexes TruckFlow depends on most for tenant dashboards, tracking, trips, expenses, and reports. It does not create indexes automatically.</div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Table</th>
                    <th>Expected index starts with</th>
                    <th>Status</th>
                    <th>Matched index</th>
                </tr>
            </thead>
            <tbody>
                @foreach($indexes as $index)
                    <tr>
                        <td>{{ $index['table'] }}</td>
                        <td>{{ $index['columns'] }}</td>
                        <td>
                            @if($index['status'] === 'ok')
                                <span class="badge bg-success">OK</span>
                            @elseif($index['status'] === 'missing_table')
                                <span class="badge bg-secondary">Missing table</span>
                            @else
                                <span class="badge bg-warning">Missing</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $index['matched_index'] ?: 'No matching index found' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends(backpack_view('blank'))

@section('content')
@include('admin.system-health.partials.nav')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Failed Jobs</h3>
    </div>
    @unless($hasTable)
        <div class="card-body"><div class="alert alert-warning mb-0">The failed_jobs table does not exist yet.</div></div>
    @else
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th>Job</th>
                        <th>Queue</th>
                        <th>Error</th>
                        <th>Failed at</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        @php
                            $payload = json_decode($job->payload, true);
                            $displayName = $payload['displayName'] ?? $payload['job'] ?? 'Queued job';
                        @endphp
                        <tr>
                            <td><div class="fw-bold">{{ class_basename($displayName) }}</div><div class="text-muted small">{{ $job->uuid }}</div></td>
                            <td>{{ $job->connection }}<div class="text-muted small">{{ $job->queue }}</div></td>
                            <td class="text-truncate" style="max-width: 420px;">{{ Str::limit($job->exception, 180) }}</td>
                            <td>{{ \Carbon\Carbon::parse($job->failed_at)->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="{{ route('admin.system-health.failed-jobs.retry', $job->id) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-primary">Retry</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.system-health.failed-jobs.delete', $job->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this failed job?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No failed jobs. Good breathing room.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($jobs, 'links'))
            <div class="card-footer">{{ $jobs->links() }}</div>
        @endif
    @endunless
</div>
@endsection

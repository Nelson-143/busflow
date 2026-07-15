<?php $__env->startSection('title', $vehicle->registration_number); ?>

<?php $__env->startSection('content'); ?>
<?php
    $currency = auth()->user()->tenant?->settings['currency'] ?? 'TZS';
    $performanceStats = [
        ['label' => 'Trips', 'value' => number_format($vehicleStats['trips']), 'hint' => $vehicleStats['completed_trips'].' completed · '.$vehicleStats['active_trips'].' active'],
        ['label' => 'Revenue', 'value' => $currency.' '.number_format($vehicleStats['revenue']), 'hint' => 'Average '.$currency.' '.number_format($vehicleStats['avg_revenue_per_trip']).' per trip'],
        ['label' => 'Expenses', 'value' => $currency.' '.number_format($vehicleStats['expenses']), 'hint' => $currency.' '.number_format($vehicleStats['pending_expenses']).' pending'],
        ['label' => 'Profit', 'value' => $currency.' '.number_format($vehicleStats['profit']), 'hint' => 'Approved expense basis', 'negative' => $vehicleStats['profit'] < 0],
        ['label' => 'Distance covered', 'value' => number_format($vehicleStats['distance']).' km', 'hint' => 'Actual distance where available'],
        ['label' => 'Cost per km', 'value' => $currency.' '.number_format($vehicleStats['avg_cost_per_km'], 2), 'hint' => 'Approved expenses / distance'],
        ['label' => 'Maintenance jobs', 'value' => number_format($vehicleStats['maintenance_jobs']), 'hint' => 'All work orders'],
        ['label' => 'Tyres changed', 'value' => number_format($vehicleStats['tyres_changed']), 'hint' => 'Installed parts history'],
        ['label' => 'Incidents', 'value' => number_format($vehicleStats['incidents']), 'hint' => 'Trip exception reports'],
    ];

    $complianceCheck = function ($date) {
        if (!$date) return 'unset';
        if ($date->isPast()) return 'expired';
        if (now()->diffInDays($date, false) <= 30) return 'soon';
        return 'ok';
    };
    $insuranceFlag = $complianceCheck($vehicle->insurance_expiry);
    $registrationFlag = $complianceCheck($vehicle->registration_expiry);
    $complianceBadge = ['expired' => 'danger', 'soon' => 'warning', 'ok' => 'success', 'unset' => 'secondary'];
    $complianceText = ['expired' => 'Expired', 'soon' => 'Expiring soon', 'ok' => 'Valid', 'unset' => 'Not set'];
    $currentAssignment = $vehicle->currentDriver;
    $assignmentTrip = $currentAssignment?->trip;
    $assignmentIsClosed = $assignmentTrip && in_array($assignmentTrip->status, ['delivered', 'completed', 'cancelled'], true);
    $documentStatus = function ($doc) {
        if (! $doc->expiry_date) return ['secondary', 'No expiry'];
        if ($doc->expiry_date->isPast()) return ['danger', 'Expired'];
        if (now()->diffInDays($doc->expiry_date, false) <= ($doc->reminder_days_before_expiry ?: 30)) return ['warning', 'Expiring soon'];
        return ['success', 'Valid'];
    };
    $attentionDocuments = $vehicle->documents->filter(function ($doc) {
        return $doc->expiry_date
            && $doc->expiry_date->lte(now()->addDays($doc->reminder_days_before_expiry ?: 30));
    });
?>
<style>
    .glance-item{padding:6px 16px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .glance-item:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .glance-item{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:10px 0 0;}
        .glance-item:first-child{border-top:0;}
    }
</style>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Fleet vehicle</div>
                <h2 class="page-title"><?php echo e($vehicle->registration_number); ?></h2>
                <div class="text-secondary"><?php echo e(trim($vehicle->make.' '.$vehicle->model) ?: ucfirst($vehicle->type)); ?> · <?php echo e(ucfirst($vehicle->ownership_type)); ?></div>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="<?php echo e(route('owner.expenses.index')); ?>" class="btn">Expenses</a>
                <a href="<?php echo e(route('owner.maintenance.create', ['vehicle' => $vehicle->id])); ?>" class="btn btn-outline-primary">Schedule maintenance</a>
                <a href="<?php echo e(route('owner.vehicles.edit', $vehicle)); ?>" class="btn btn-primary">Edit vehicle</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if($vehicle->maintenance_lockout): ?>
            <div class="alert alert-danger"><strong>Vehicle locked from assignment.</strong> <?php echo e($vehicle->maintenance_lockout_reason ?: 'Complete the required maintenance to unlock this vehicle.'); ?></div>
        <?php elseif($vehicle->service_remaining_km !== null && $vehicle->service_remaining_km <= 500): ?>
            <div class="alert alert-warning"><strong>Service <?php echo e($vehicle->service_remaining_km <= 0 ? 'overdue by '.number_format(abs($vehicle->service_remaining_km)).' km' : 'due in '.number_format($vehicle->service_remaining_km).' km'); ?>.</strong> Schedule maintenance before the next long trip.</div>
        <?php endif; ?>
        <?php if($attentionDocuments->isNotEmpty()): ?>
            <div class="alert alert-warning">
                <strong>Document attention:</strong>
                <?php echo e($attentionDocuments->take(3)->map(fn ($doc) => $doc->display_name.' '.($doc->expiry_date->isPast() ? 'expired' : 'expires').' '.$doc->expiry_date->format('d M Y'))->join(', ')); ?>.
            </div>
        <?php endif; ?>
        <?php if($vehicle->type === 'trailer' && $vehicle->towingVehicles->isNotEmpty()): ?>
            <div class="alert alert-info">
                This trailer is attached to <?php echo e($vehicle->towingVehicles->pluck('registration_number')->join(', ')); ?>. Trip, expense and incident activity below follows the attached vehicle.
            </div>
        <?php endif; ?>

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card h-100">
                    <img class="card-img-top" style="height:230px;object-fit:contain;background:#f7fbf5" src="<?php echo e($vehicle->image_url ? asset('storage/'.$vehicle->image_url) : asset('assets/svg/'.($vehicle->type === 'motorcycle' ? 'motorbike' : ($vehicle->type === 'van' ? 'car-suv' : 'truck')).'.svg')); ?>" alt="<?php echo e($vehicle->registration_number); ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold"><?php echo e(trim($vehicle->make.' '.$vehicle->model) ?: ucfirst($vehicle->type)); ?></div>
                                <div class="text-secondary"><?php echo e($vehicle->year ?: 'Year not set'); ?> · <?php echo e(ucfirst($vehicle->fuel_type)); ?></div>
                            </div>
                            <span class="badge bg-<?php echo e($vehicle->status_badge); ?>-lt"><?php echo e(ucwords(str_replace('_', ' ', $vehicle->status))); ?></span>
                        </div>
                        <hr>
                        <div class="row g-3">
                            <div class="col-6"><div class="subheader">Odometer</div><?php echo e(number_format((float) $vehicle->current_odometer_km)); ?> km</div>
                            <div class="col-6"><div class="subheader">Location</div><?php echo e($vehicle->current_location ?: 'Not set'); ?></div>
                            <div class="col-6"><div class="subheader">Payload</div><?php echo e(number_format((float) $vehicle->capacity_kg)); ?> kg</div>
                            <div class="col-6"><div class="subheader">Tires</div><?php echo e($vehicle->tire_capacity); ?> capacity</div>
                            <div class="col-6"><div class="subheader">Available from</div><?php echo e($vehicle->available_from?->format('M d, H:i') ?: 'Now'); ?></div>
                            <div class="col-6"><div class="subheader">Fuel tank</div><?php echo e($vehicle->fuel_capacity_liters ? number_format((float) $vehicle->fuel_capacity_liters).' L' : 'Not set'); ?></div>
                            <div class="col-6"><div class="subheader">VIN</div><?php echo e($vehicle->chassis_number ?: 'Not set'); ?></div>
                            <div class="col-6"><div class="subheader">GPS</div><?php echo e($vehicle->gps_device_id ?: 'Not set'); ?></div>
                            <?php if($vehicle->type === 'trailer'): ?>
                                <div class="col-12"><div class="subheader">Attached to vehicle</div><?php echo e($vehicle->towingVehicles->pluck('registration_number')->join(', ') ?: 'Not attached'); ?></div>
                            <?php else: ?>
                                <div class="col-12"><div class="subheader">Attached trailer</div><?php echo e($vehicle->trailer?->registration_number ?: 'No trailer attached'); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row row-cards">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header"><h3 class="card-title">Current assignment</h3></div>
                            <div class="card-body">
                                <?php if($currentAssignment?->driver && ! $assignmentIsClosed): ?>
                                    <div class="h3 mb-1"><?php echo e($currentAssignment->driver->name); ?></div>
                                    <div class="text-secondary"><?php echo e($currentAssignment->driver->phone ?: 'No phone'); ?></div>
                                    <div class="mt-3"><span class="badge bg-blue-lt">Assigned <?php echo e($currentAssignment->assigned_at?->diffForHumans()); ?></span></div>
                                    <?php if($assignmentTrip): ?>
                                        <a href="<?php echo e(route('dispatcher.trips.show', $assignmentTrip)); ?>" class="btn mt-3">Open assigned trip</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="empty">
                                        <div class="empty-title">No active driver assignment</div>
                                        <div class="empty-subtitle text-secondary">
                                            <?php if($assignmentIsClosed): ?>
                                                Last assignment is closed and remains in trip history below.
                                            <?php else: ?>
                                                This vehicle can be assigned when dispatch-ready.
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header"><h3 class="card-title">Current trip</h3></div>
                            <div class="card-body">
                                <?php if($activeTrip): ?>
                                    <div class="d-flex justify-content-between gap-2">
                                        <div>
                                            <a class="h3 text-reset" href="<?php echo e(route('dispatcher.trips.show', $activeTrip)); ?>"><?php echo e($activeTrip->trip_number); ?></a>
                                            <div class="text-secondary"><?php echo e($activeTrip->origin_location); ?> to <?php echo e($activeTrip->destination_location); ?></div>
                                        </div>
                                        <span class="badge bg-<?php echo e($activeTrip->status_badge); ?>-lt align-self-start"><?php echo e($activeTrip->status_label); ?></span>
                                    </div>
                                    <div class="row g-2 mt-3">
                                        <div class="col-6"><div class="subheader">Driver</div><?php echo e($activeTrip->driver?->name ?: 'Not assigned'); ?></div>
                                        <div class="col-6"><div class="subheader">ETA</div><?php echo e($activeTrip->planned_arrival?->format('M d, H:i') ?: 'Not set'); ?></div>
                                    </div>
                                <?php else: ?>
                                    <div class="empty"><div class="empty-title">No active trip</div><div class="empty-subtitle text-secondary">Completed and cancelled trips remain in history below.</div></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Performance &amp; costs</h3></div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <?php $__currentLoopData = $performanceStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-6 col-md-4 col-lg-3 glance-item">
                                            <div class="subheader"><?php echo e($stat['label']); ?></div>
                                            <div class="h3 mb-1 <?php echo e(!empty($stat['negative']) ? 'text-danger' : ''); ?>"><?php echo e($stat['value']); ?></div>
                                            <div class="text-secondary small"><?php echo e($stat['hint']); ?></div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Recent trip financials</h3>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Trip</th>
                                            <th>Route</th>
                                            <th class="text-end">Revenue</th>
                                            <th class="text-end">Expenses</th>
                                            <th class="text-end">Profit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $recentTripFinancials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <?php($trip = $row['trip'])
                                            <tr>
                                                <td>
                                                    <a href="{{ route('dispatcher.trips.show', $trip) }}" class="fw-semibold">{{ $trip->trip_number }}</a>
                                                    <div class="text-secondary">{{ ($trip->actual_arrival ?: $trip->planned_arrival ?: $trip->created_at)?->format('M d, Y') }}</div>
                                                </td>
                                                <td>{{ $trip->origin_location }}<div class="text-secondary">to {{ $trip->destination_location }}</div></td>
                                                <td class="text-end">{{ number_format((float) $row['revenue']) }}</td>
                                                <td class="text-end">{{ number_format((float) $row['expenses']) }}</td>
                                                <td class="text-end {{ $row['profit'] < 0 ? 'text-danger' : 'text-success' }}">{{ number_format((float) $row['profit']) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-secondary py-4">Completed trip financials will appear here after the vehicle finishes trips.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Compliance and service</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="subheader">Insurance expiry</div>
                                <div class="fw-semibold">{{ $vehicle->insurance_expiry?->format('d M Y') ?: 'Not set' }}</div>
                                <span class="badge bg-{{ $complianceBadge[$insuranceFlag] }}-lt mt-1">{{ $complianceText[$insuranceFlag] }}</span>
                            </div>
                            <div class="col-md-3">
                                <div class="subheader">Registration expiry</div>
                                <div class="fw-semibold">{{ $vehicle->registration_expiry?->format('d M Y') ?: 'Not set' }}</div>
                                <span class="badge bg-{{ $complianceBadge[$registrationFlag] }}-lt mt-1">{{ $complianceText[$registrationFlag] }}</span>
                            </div>
                            <div class="col-md-3"><div class="subheader">Last service</div><div class="fw-semibold">{{ $vehicle->last_service_odometer ? number_format((float) $vehicle->last_service_odometer).' km' : 'Not set' }}</div></div>
                            <div class="col-md-3"><div class="subheader">Next service</div><div class="fw-semibold">{{ $vehicle->next_service_odometer ? number_format((float) $vehicle->next_service_odometer).' km' : 'Not set' }}</div></div>
                        </div>

                        <hr>

                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <h4 class="mb-1">Custom vehicle documents</h4>
                                <div class="text-secondary">Track any expiry-based document, permit, inspection, certificate or trailer-related file.</div>
                            </div>
                            <span class="badge bg-{{ $attentionDocuments->isNotEmpty() ? 'warning' : 'success' }}-lt">{{ $attentionDocuments->count() }} need attention</span>
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-vcenter">
                                <thead><tr><th>Document</th><th>Type</th><th>Expiry</th><th>Reminder</th><th>Status</th></tr></thead>
                                <tbody>
                                    @php($visibleDocuments = $vehicle->documents->take(6))
                                    @if($visibleDocuments->isEmpty())
                                        <tr><td colspan="5" class="text-center text-secondary py-3">No custom compliance documents yet.</td></tr>
                                    @else
                                        @foreach($visibleDocuments as $docItem)
                                            @php([$docTone, $docText] = $documentStatus($docItem))
                                            <tr>
                                                <td><a href="{{ asset('storage/'.$docItem->file_url) }}" target="_blank" class="fw-semibold">{{ $docItem->display_name }}</a></td>
                                                <td>{{ ucwords(str_replace('_', ' ', $docItem->type)) }}</td>
                                                <td>{{ $docItem->expiry_date?->format('d M Y') ?? 'No expiry' }}</td>
                                                <td>{{ $docItem->reminder_days_before_expiry ?: 30 }} days</td>
                                                <td><span class="badge bg-{{ $docTone }}-lt">{{ $docText }}</span></td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <form method="POST" action="{{ route('owner.vehicles.documents.store', $vehicle) }}" enctype="multipart/form-data" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-2">
                                <label class="form-label">Type</label>
                                <input name="type" class="form-control" placeholder="Permit" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Document name</label>
                                <input name="document_name" class="form-control" placeholder="Road service license">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Expiry</label>
                                <input type="date" name="expiry_date" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Reminder</label>
                                <input type="number" min="1" max="365" name="reminder_days_before_expiry" value="30" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">File</label>
                                <input type="file" name="document" class="form-control" accept=".pdf,image/*" required>
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-primary w-100">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- All vehicle history grouped into one tabbed card instead of six separate stacked cards --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Vehicle records</h3>
                    </div>
                    <ul class="nav nav-tabs px-3 pt-2" data-bs-toggle="tabs">
                        <li class="nav-item"><a href="#tab-trips" class="nav-link active" data-bs-toggle="tab">Trips</a></li>
                        <li class="nav-item"><a href="#tab-expenses" class="nav-link" data-bs-toggle="tab">Expenses</a></li>
                        <li class="nav-item"><a href="#tab-maintenance" class="nav-link" data-bs-toggle="tab">Maintenance</a></li>
                        <li class="nav-item"><a href="#tab-incidents" class="nav-link" data-bs-toggle="tab">Incidents</a></li>
                        <li class="nav-item"><a href="#tab-assets" class="nav-link" data-bs-toggle="tab">Assets</a></li>
                        <li class="nav-item"><a href="#tab-documents" class="nav-link" data-bs-toggle="tab">Documents</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active show" id="tab-trips">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead><tr><th>Trip</th><th>Route</th><th>Driver</th><th>Revenue</th><th>Status</th></tr></thead>
                                    <tbody>
                                        @forelse($recordTrips as $trip)
                                            @php($tripRevenue = $trip->financials?->allocated_revenue ?? ($trip->shipmentOrder?->invoices?->sum('total_amount') ?: ($trip->shipmentOrder?->final_amount ?: $trip->shipmentOrder?->quoted_amount)))
                                            <tr>
                                                <td><a href="{{ route('dispatcher.trips.show', $trip) }}">{{ $trip->trip_number }}</a><div class="text-secondary">{{ $trip->planned_departure?->format('M d, Y') }}</div></td>
                                                <td>{{ $trip->origin_location }}<div class="text-secondary">to {{ $trip->destination_location }}</div></td>
                                                <td>{{ $trip->driver?->name ?: 'Not assigned' }}</td>
                                                <td>{{ number_format((float) $tripRevenue) }}</td>
                                                <td><span class="badge bg-{{ $trip->status_badge }}-lt">{{ $trip->status_label }}</span></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-secondary py-4">No trips recorded for this vehicle.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-expenses">
                            <div class="d-flex justify-content-end p-3 pb-0"><a href="{{ route('owner.expenses.index') }}" class="btn btn-sm">All expenses</a></div>
                            <div class="list-group list-group-flush">
                                @forelse($vehicle->expenses as $expense)
                                    <a href="{{ route('owner.expenses.show', $expense) }}" class="list-group-item list-group-item-action">
                                        <div class="d-flex justify-content-between gap-2">
                                            <div>
                                                <div class="fw-semibold">{{ $expense->category_label }}</div>
                                                <div class="text-secondary">{{ $expense->supplier_name ?: ($expense->trip?->trip_number ? 'Trip '.$expense->trip->trip_number : 'Company expense') }}</div>
                                            </div>
                                            <div class="text-end">
                                                <div>{{ number_format((float) $expense->amount) }}</div>
                                                <span class="badge bg-{{ $expense->status_badge }}-lt">{{ $expense->status }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="list-group-item text-secondary">No vehicle expenses recorded.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-maintenance">
                            <div class="table-responsive">
                                <table class="table card-table">
                                    <thead><tr><th>Service</th><th>Schedule</th><th>Status</th><th>Odometer</th><th>Cost</th><th>Expenses</th></tr></thead>
                                    <tbody>
                                        @forelse($vehicle->maintenanceLogs as $log)
                                            <tr>
                                                <td><a href="{{ route('owner.maintenance.show', $log) }}">{{ ucwords(str_replace('_', ' ', $log->service_type)) }}</a></td>
                                                <td>{{ $log->scheduled_at?->format('d M Y') ?? 'Not set' }}</td>
                                                <td>{{ ucwords(str_replace('_', ' ', $log->status)) }}</td>
                                                <td>{{ $log->odometer_at_service ? number_format((float) $log->odometer_at_service).' km' : 'Pending' }}</td>
                                                <td>{{ number_format((float) ($log->status === 'completed' ? $log->total_cost : $log->estimated_cost), 2) }}</td>
                                                <td>{{ number_format((float) $log->expenses->whereIn('status', ['approved', 'reimbursed'])->sum('amount'), 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-secondary py-4">No maintenance history recorded.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-incidents">
                            <div class="table-responsive">
                                <table class="table card-table">
                                    <thead><tr><th>Incident</th><th>Trip</th><th>Status</th><th>Notes</th></tr></thead>
                                    <tbody>
                                        @forelse($incidents as $incident)
                                            <tr>
                                                <td><div class="fw-semibold">{{ ucwords(str_replace('_', ' ', $incident->type)) }}</div><div class="text-secondary">{{ $incident->created_at->format('d M Y H:i') }}</div></td>
                                                <td>{{ $incident->trip?->trip_number ?? 'No trip' }}</td>
                                                <td><span class="badge bg-{{ $incident->status === 'open' ? 'danger' : ($incident->status === 'actioned' ? 'blue' : 'success') }}-lt">{{ ucwords($incident->status) }}</span></td>
                                                <td>{{ $incident->resolution_notes ?: $incident->description }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-secondary py-4">No incidents recorded for this vehicle.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-assets">
                            <div class="d-flex justify-content-end p-3 pb-0"><a href="{{ route('owner.assets.index') }}" class="btn btn-sm btn-outline-secondary">Asset register</a></div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead><tr><th>Asset</th><th>Category / position</th><th>Usage</th><th>Wear</th><th>Condition</th></tr></thead>
                                    <tbody>
                                        @forelse($vehicle->assets as $asset)
                                            <tr>
                                                <td><a href="{{ route('owner.assets.show', $asset) }}" class="fw-medium text-reset">{{ $asset->name }}</a><div class="text-secondary">{{ $asset->serial_number ?: 'No serial' }}</div></td>
                                                <td>{{ ucwords(str_replace('_', ' ', $asset->category)) }}<div class="text-secondary">{{ $asset->position ?: 'Not set' }}</div></td>
                                                <td>{{ number_format($asset->distance_used_km) }} km<div class="text-secondary">{{ $asset->remaining_km === null ? 'No lifespan set' : number_format($asset->remaining_km).' km remaining' }}</div></td>
                                                <td>{{ $asset->wear_percentage }}%</td>
                                                <td>@if($asset->fraud_flag)<span class="badge bg-danger-lt">Fraud review</span>@else<span class="badge bg-{{ $asset->condition === 'replace' ? 'danger' : ($asset->condition === 'fair' ? 'warning' : 'success') }}-lt">{{ ucfirst($asset->condition) }}</span>@endif</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-secondary py-4">No vehicle assets recorded.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-documents">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead><tr><th>Document</th><th>Type</th><th>Issue date</th><th>Expiry</th><th>Status</th></tr></thead>
                                    <tbody>
                                        @forelse($vehicle->documents as $tabDoc)
                                            @php
                                                [$tabDocTone, $tabDocText] = $documentStatus($tabDoc);
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?php echo e(asset('storage/'.$tabDoc->file_url)); ?>" target="_blank" class="fw-semibold"><?php echo e($tabDoc->display_name); ?></a>
                                                    <div class="text-secondary">Reminder <?php echo e($tabDoc->reminder_days_before_expiry ?: 30); ?> days before expiry</div>
                                                </td>
                                                <td><?php echo e(ucwords(str_replace('_', ' ', $tabDoc->type))); ?></td>
                                                <td><?php echo e($tabDoc->issue_date?->format('d M Y') ?? 'Not set'); ?></td>
                                                <td><?php echo e($tabDoc->expiry_date?->format('d M Y') ?? 'No expiry'); ?></td>
                                                <td><span class="badge bg-<?php echo e($tabDocTone); ?>-lt"><?php echo e($tabDocText); ?></span></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr><td colspan="5" class="text-center text-secondary py-4">No vehicle documents uploaded yet.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-body border-top">
                                <form method="POST" action="<?php echo e(route('owner.vehicles.documents.store', $vehicle)); ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
                                    <?php echo csrf_field(); ?>
                                    <div class="col-md-2">
                                        <label class="form-label">Type</label>
                                        <input name="type" class="form-control" placeholder="Insurance" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Document name</label>
                                        <input name="document_name" class="form-control" placeholder="Comprehensive cover 2026">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Expiry</label>
                                        <input type="date" name="expiry_date" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Reminder days</label>
                                        <input type="number" min="1" max="365" name="reminder_days_before_expiry" value="30" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">File</label>
                                        <input type="file" name="document" class="form-control" accept=".pdf,image/*" required>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-primary w-100">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsections

<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\busflow\resources\views\company\owner\vehicles\show.blade.php ENDPATH**/ ?>
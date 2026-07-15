<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $maintenance->job_card_number }} - {{ $mode === 'blank' ? 'Blank Checklist' : 'Completed Job Card' }}</title>
     <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <style>
        :root { --ink: #172033; --muted: #667085; --line: #d7dce5; --soft: #f6f8fb; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; color: var(--ink); font: 12px/1.45 Arial, sans-serif; background: #eef2f6; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; padding: 28px; border: 1px solid var(--line); }
        .toolbar { max-width: 960px; margin: 0 auto 14px; text-align: right; }
        .toolbar button { border: 0; background: #206bc4; color: #fff; padding: 9px 14px; border-radius: 4px; font-weight: 700; }
        h1, h2, h3, p { margin: 0; }
        h1 { font-size: 22px; letter-spacing: .03em; text-transform: uppercase; }
        h2 { font-size: 15px; margin-bottom: 8px; }
        .muted { color: var(--muted); }
        .header { display: flex; justify-content: space-between; gap: 20px; border-bottom: 2px solid var(--ink); padding-bottom: 14px; margin-bottom: 18px; }
        .brand { font-size: 18px; font-weight: 800; }
        .job-number { text-align: right; }
        .job-band { border: 2px solid var(--ink); padding: 9px 12px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; font-weight: 800; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 18px; }
        .field { border: 1px solid var(--line); padding: 8px; min-height: 48px; }
        .label { color: var(--muted); font-size: 10px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; }
        .value { font-weight: 700; }
        .section { margin-top: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid var(--line); padding: 7px; vertical-align: top; }
        th { background: var(--soft); text-align: left; font-size: 10px; text-transform: uppercase; color: var(--muted); }
        .status { display: inline-block; min-width: 58px; padding: 2px 6px; border: 1px solid var(--line); border-radius: 3px; text-align: center; font-weight: 700; }
        .status-ok { color: #0f7b4d; }
        .status-repair { color: #9a5b00; }
        .status-critical { color: #b42318; }
        .blank-line { display: block; min-height: 20px; border-bottom: 1px solid var(--ink); }
        .check-cell { width: 50px; height: 24px; text-align: center; font-weight: 700; }
        .signature-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: 44px; }
        .signature { border-top: 1px solid var(--ink); padding-top: 8px; min-height: 54px; }
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .sheet { border: 0; max-width: none; padding: 12mm; }
            .section { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Print</button></div>
    <main class="sheet">
        <div class="header">
            <div>
                <div class="brand">{{ $tenant?->name ?? 'TruckFlow' }}</div>
                <div class="muted">{{ $mode === 'blank' ? 'Blank Service & Maintenance Checklist' : 'Completed Service & Maintenance Form' }}</div>
            </div>
            <div class="job-number">
                <h1>{{ $maintenance->job_card_number }}</h1>
                <div class="muted">Printed {{ now()->format('d M Y H:i') }}</div>
            </div>
        </div>

        <div class="job-band">
            <span>JOB CARD NUMBER</span>
            <span>{{ $maintenance->job_card_number }}</span>
        </div>

        <div class="grid">
            <div class="field"><div class="label">Vehicle</div><div class="value">{{ $maintenance->vehicle?->registration_number }}</div></div>
            <div class="field"><div class="label">Service type</div><div class="value">{{ ucwords(str_replace('_', ' ', $maintenance->service_type)) }}</div></div>
            <div class="field"><div class="label">Status</div><div class="value">{{ ucwords(str_replace('_', ' ', $maintenance->status)) }}</div></div>
            <div class="field"><div class="label">Priority</div><div class="value">{{ ucfirst($maintenance->priority) }}</div></div>
            @if($workshopUsesOperationLocation)
                <div class="field"><div class="label">Operation location</div><div class="value">{{ $maintenance->operation_location ?: 'Not set' }}</div></div>
            @endif
            <div class="field"><div class="label">Scheduled</div><div class="value">{{ $maintenance->scheduled_at?->format('d M Y H:i') ?? 'Not set' }}</div></div>
            <div class="field"><div class="label">Expected finish</div><div class="value">{{ $maintenance->expected_finish_at?->format('d M Y H:i') ?? 'Not set' }}</div></div>
            <div class="field"><div class="label">Driver</div><div class="value">{!! $mode === 'blank' && blank($maintenance->driver_name) ? '<span class="blank-line"></span>' : e($maintenance->driver_name ?: $maintenance->vehicle?->currentDriver?->driver?->name ?: 'Not recorded') !!}</div></div>
            <div class="field"><div class="label">Mechanic</div><div class="value">{!! $mode === 'blank' && blank($maintenance->mechanic_name) ? '<span class="blank-line"></span>' : e($maintenance->mechanic_name ?: $maintenance->mechanic?->name ?: 'Not recorded') !!}</div></div>
            <div class="field"><div class="label">Foreman</div><div class="value">{!! $mode === 'blank' && blank($maintenance->foreman_name) ? '<span class="blank-line"></span>' : e($maintenance->foreman_name ?: 'Not recorded') !!}</div></div>
            <div class="field"><div class="label">Workshop manager</div><div class="value">{!! $mode === 'blank' && blank($maintenance->manager_name) ? '<span class="blank-line"></span>' : e($maintenance->manager_name ?: 'Not recorded') !!}</div></div>
            <div class="field"><div class="label">Odometer</div><div class="value">{!! $mode === 'blank' ? '<span class="blank-line"></span>' : e($maintenance->latestInspection?->odometer_km ?? $maintenance->odometer_at_service ?? 'Not recorded') !!}</div></div>
        </div>

        <section class="section">
            <h2>Work Requested</h2>
            <div class="field">{{ $maintenance->work_requested ?: 'No work request details entered.' }}</div>
        </section>

        <section class="section">
            <h2>Inspection Checklist</h2>
            @if($mode === 'blank')
                <table>
                    <thead><tr><th>System</th><th class="check-cell">OK</th><th class="check-cell">Repair</th><th class="check-cell">Critical</th><th>Comments</th></tr></thead>
                    <tbody>
                        @foreach($inspectionItems as $label)
                            <tr>
                                <td>{{ $label }}</td>
                                <td class="check-cell"></td>
                                <td class="check-cell"></td>
                                <td class="check-cell"></td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="field" style="margin-top:8px; min-height:56px;"><strong>Inspection remarks:</strong></div>
            @else
                <table>
                    <thead><tr><th>System</th><th>Status</th><th>System</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach(collect($inspectionItems)->chunk(2) as $chunk)
                            <tr>
                                @foreach($chunk as $key => $label)
                                    @php $status = data_get($maintenance->latestInspection?->checklist, $key, 'na'); @endphp
                                    <td>{{ $label }}</td>
                                    <td><span class="status status-{{ $status }}">{{ strtoupper(str_replace('_', ' ', $status)) }}</span></td>
                                @endforeach
                                @if($chunk->count() === 1)<td></td><td></td>@endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($maintenance->latestInspection?->remarks)
                    <div class="field" style="margin-top:8px;"><strong>Inspection remarks:</strong> {{ $maintenance->latestInspection->remarks }}</div>
                @endif
            @endif
        </section>

        <section class="section">
            <h2>Defects Found</h2>
            <table>
                <thead><tr><th>Category</th><th>Component</th><th>Problem</th><th>Severity</th><th>Action</th><th>Status</th></tr></thead>
                <tbody>
                    @if($mode === 'blank')
                        @for($i = 0; $i < 6; $i++)
                            <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                        @endfor
                    @else
                        @forelse($maintenance->defects as $defect)
                        <tr>
                            <td>{{ $defect->category }}</td>
                            <td>{{ $defect->component }}</td>
                            <td>{{ $defect->problem }}</td>
                            <td>{{ ucfirst($defect->severity) }}</td>
                            <td>{{ ucfirst($defect->action_required) }}</td>
                            <td>{{ ucfirst($defect->status) }}</td>
                        </tr>
                        @empty
                            <tr><td colspan="6">No defects recorded.</td></tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </section>

        <div class="two-col section">
            <section>
                <h2>Spare Parts</h2>
                <table>
                    <thead><tr><th>Part</th><th>Movement</th><th>Qty</th><th>Cost</th></tr></thead>
                    <tbody>
                        @if($mode === 'blank')
                            @for($i = 0; $i < 5; $i++)
                                <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
                            @endfor
                        @else
                            @forelse($maintenance->partMovements as $movement)
                            <tr>
                                <td>{{ $movement->part?->name ?? 'Part removed' }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}</td>
                                <td>{{ number_format((float) $movement->quantity) }}</td>
                                <td>{{ number_format((float) $movement->total_cost, 2) }}</td>
                            </tr>
                            @empty
                                <tr><td colspan="4">No parts recorded.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </section>
            <section>
                <h2>Labour</h2>
                <table>
                    <thead><tr><th>Mechanic</th><th>Hours</th><th>Cost</th></tr></thead>
                    <tbody>
                        @if($mode === 'blank')
                            @for($i = 0; $i < 5; $i++)
                                <tr><td>&nbsp;</td><td></td><td></td></tr>
                            @endfor
                        @else
                            @forelse($maintenance->labourLogs as $labour)
                            <tr>
                                <td>{{ $labour->mechanic?->name ?? 'Unassigned' }}</td>
                                <td>{{ number_format((float) $labour->hours, 2) }}</td>
                                <td>{{ number_format((float) $labour->total_cost, 2) }}</td>
                            </tr>
                            @empty
                                <tr><td colspan="3">No labour recorded.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </section>
        </div>

        <section class="section">
            <h2>Completion</h2>
            <div class="field" style="{{ $mode === 'blank' ? 'min-height:72px;' : '' }}">{{ $mode === 'blank' ? '' : ($maintenance->work_performed ?: 'Work completion notes not recorded yet.') }}</div>
        </section>

        @if($mode === 'completed')
            <section class="section">
                <h2>Cost Summary</h2>
                <div class="grid">
                    <div class="field"><div class="label">Labour</div><div class="value">{{ number_format((float) $maintenance->labor_cost, 2) }}</div></div>
                    <div class="field"><div class="label">Parts</div><div class="value">{{ number_format((float) $maintenance->parts_cost, 2) }}</div></div>
                    <div class="field"><div class="label">Total</div><div class="value">{{ number_format((float) $maintenance->total_cost, 2) }}</div></div>
                    <div class="field"><div class="label">Expenses</div><div class="value">{{ number_format((float) $maintenance->expenses->sum('amount'), 2) }}</div></div>
                </div>
            </section>
        @endif

        <section class="section">
            <h2>Approvals</h2>
            <div class="signature-grid">
                @foreach(['driver' => 'Driver', 'mechanic' => 'Mechanic', 'foreman' => 'Foreman', 'manager' => 'Workshop Manager'] as $stage => $label)
                    @php $approval = data_get($maintenance->approvals, $stage); @endphp
                    @php $manualName = $stage === 'driver' ? $maintenance->driver_name : ($stage === 'mechanic' ? ($maintenance->mechanic_name ?: $maintenance->mechanic?->name) : ($stage === 'foreman' ? $maintenance->foreman_name : $maintenance->manager_name)); @endphp
                    <div class="signature">
                        <strong>{{ $label }}</strong><br>
                        {{ $mode === 'blank' ? $manualName : ($approval['name'] ?? $manualName) }}<br>
                        <span class="muted">{{ $mode === 'blank' ? 'Signature / Date' : (isset($approval['approved_at']) ? \Carbon\Carbon::parse($approval['approved_at'])->format('d M Y H:i') : 'Signature / Date') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>

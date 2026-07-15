<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $shipmentOrder->order_number }} | Tracking</title>
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --ink:#1c2541;
            --ink-soft:#3a4566;
            --paper:#f6f4ee;
            --paper-raised:#ffffff;
            --line:#ded7c4;
            --rust:#b5413a;
            --moss:#3f7d58;
            --amber:#c98a2d;
            --steel:#3a6ea5;
            --slate:#7a7567;
            --shadow:rgba(28,37,65,.10);
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            min-height:100vh;
            background:var(--paper);
            color:var(--ink);
            font-family:'Inter',system-ui,sans-serif;
            -webkit-font-smoothing:antialiased;
        }
        a{color:inherit;text-decoration:none;}
        a:focus-visible, button:focus-visible{outline:2px solid var(--steel);outline-offset:2px;}

        .wrap{max-width:980px;margin:0 auto;padding:32px 18px 64px;}

        .eyebrow{
            font-family:'IBM Plex Mono',monospace;
            text-transform:uppercase;
            font-size:.7rem;
            letter-spacing:.14em;
            color:var(--slate);
        }
        h1,h2,h3{margin:0;}

        /* ---------- Ticket header ---------- */
        .ticket{
            background:var(--paper-raised);
            border:1px solid var(--line);
            border-radius:6px;
            box-shadow:0 20px 50px var(--shadow);
            margin-bottom:24px;
            overflow:hidden;
        }
        .ticket-strip{
            height:6px;
            background:repeating-linear-gradient(90deg, var(--ink) 0 9px, transparent 9px 18px);
        }
        .ticket-body{
            padding:28px 30px 26px;
            display:flex;
            flex-wrap:wrap;
            gap:24px;
            justify-content:space-between;
        }
        .carrier-block{display:flex;gap:14px;align-items:flex-start;}
        .carrier-mark{
            width:46px;height:46px;flex:none;
            display:grid;place-items:center;
            border-radius:8px;
            background:rgba(63,125,88,.12);
            color:var(--moss);
        }
        .carrier-name{
            font-family:'Big Shoulders Display',sans-serif;
            font-weight:800;
            text-transform:uppercase;
            font-size:clamp(1.4rem,4vw,1.9rem);
            line-height:1.05;
            letter-spacing:.01em;
        }
        .carrier-sub{color:var(--slate);font-size:.85rem;margin-top:2px;}

        .order-block{text-align:right;}
        .order-no{
            font-family:'IBM Plex Mono',monospace;
            font-weight:600;
            font-size:clamp(1.25rem,3vw,1.55rem);
            letter-spacing:.01em;
        }
        .stamp{
            display:inline-flex;align-items:center;gap:7px;
            border:2px dashed currentColor;
            border-radius:6px;
            padding:6px 14px;
            margin-top:10px;
            transform:rotate(-3deg);
            font-family:'Big Shoulders Display',sans-serif;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.06em;
            font-size:.85rem;
        }
        .stamp .dot{width:7px;height:7px;border-radius:50%;background:currentColor;}

        /* Status colour mapping (kept compatible with bg-*-lt classes already used in PHP) */
        .bg-primary-lt, .bg-dark-lt{color:var(--ink);}
        .bg-secondary-lt{color:var(--slate);}
        .bg-success-lt{color:var(--moss);}
        .bg-warning-lt{color:var(--amber);}
        .bg-danger-lt{color:var(--rust);}
        .bg-info-lt{color:var(--steel);}
        .bg-light-lt{color:var(--slate);}

        /* Route line inside the ticket */
        .route{
            display:flex;align-items:center;gap:12px;
            padding:0 30px 24px;
            color:var(--ink-soft);
        }
        .route .city{font-weight:600;white-space:nowrap;}
        .route .city small{display:block;color:var(--slate);font-weight:500;font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;}
        .route .track{flex:1;position:relative;height:2px;border-top:2px dotted var(--line);}
        .route .track svg{position:absolute;top:-9px;left:calc(var(--progress, 20%) - 9px);color:var(--moss);}

        /* ---------- Stepper ---------- */
        .panel{
            background:var(--paper-raised);
            border:1px solid var(--line);
            border-radius:6px;
            padding:26px 28px;
        }
        .panel + .panel{margin-top:20px;}
        .panel h2{
            font-family:'Big Shoulders Display',sans-serif;
            font-size:1.05rem;
            text-transform:uppercase;
            letter-spacing:.04em;
            font-weight:700;
            color:var(--ink);
            margin-bottom:18px;
        }

        .stepper{display:flex;justify-content:space-between;position:relative;margin:8px 0 4px;}
        .stepper::before{
            content:"";position:absolute;top:13px;left:13px;right:13px;height:2px;background:var(--line);
        }
        .stepper-fill{
            position:absolute;top:13px;left:13px;height:2px;background:var(--moss);
            width:var(--fill,0%);
        }
        .step{flex:1;text-align:center;position:relative;z-index:1;}
        .step .num{
            width:26px;height:26px;margin:0 auto 8px;
            border-radius:50%;
            background:var(--paper-raised);
            border:2px solid var(--line);
            display:grid;place-items:center;
            font-family:'IBM Plex Mono',monospace;
            font-size:.65rem;color:var(--slate);
        }
        .step.done .num{background:var(--moss);border-color:var(--moss);color:#fff;}
        .step.current .num{background:var(--amber);border-color:var(--amber);color:#fff;animation:pulse 1.8s ease-in-out infinite;}
        .step .label{font-size:.72rem;color:var(--ink-soft);line-height:1.3;}
        @keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(201,138,45,.35);}50%{box-shadow:0 0 0 6px rgba(201,138,45,.12);}}
        @media (prefers-reduced-motion: reduce){.step.current .num{animation:none;}}

        @media (max-width:680px){
            .stepper{flex-direction:column;gap:14px;align-items:flex-start;}
            .stepper::before, .stepper-fill{display:none;}
            .step{display:flex;align-items:center;gap:10px;text-align:left;}
            .step .num{margin:0;}
        }

        /* ---------- Field rows (manifest style) ---------- */
        .field{
            display:flex;justify-content:space-between;align-items:baseline;gap:14px;
            padding:10px 0;border-bottom:1px dashed var(--line);
        }
        .field:last-child{border-bottom:0;}
        .field .label{
            font-family:'IBM Plex Mono',monospace;
            font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--slate);
            white-space:nowrap;
        }
        .field .value{font-weight:600;text-align:right;}
        .field .value.muted{color:var(--slate);font-weight:500;}

        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
        @media (max-width:760px){.grid-2{grid-template-columns:1fr;}}

        .note{
            display:flex;gap:10px;align-items:flex-start;
            background:rgba(58,110,165,.07);
            border:1px solid rgba(58,110,165,.18);
            border-radius:6px;padding:12px 14px;
            font-size:.85rem;color:var(--ink-soft);
            margin-top:18px;
        }
        .note svg{flex:none;color:var(--steel);margin-top:1px;}

        /* ---------- Timeline ---------- */
        .entry{display:grid;grid-template-columns:84px 18px 1fr;gap:0 14px;}
        .entry .time{
            font-family:'IBM Plex Mono',monospace;font-size:.72rem;color:var(--slate);
            padding-top:2px;text-align:right;
        }
        .entry .rail{position:relative;}
        .entry .rail .dot{width:12px;height:12px;border-radius:50%;background:var(--steel);box-shadow:0 0 0 4px rgba(58,110,165,.14);}
        .entry .rail .line{position:absolute;top:14px;left:5px;bottom:-6px;width:2px;background:var(--line);}
        .entry:last-child .rail .line{display:none;}
        .entry .content{padding-bottom:20px;}
        .entry .top{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;}
        .entry .trip{font-weight:700;}
        .entry .od{color:var(--slate);font-size:.85rem;margin-top:2px;}
        .entry .meta{display:flex;gap:18px;flex-wrap:wrap;margin-top:8px;font-size:.8rem;color:var(--ink-soft);}
        .entry .meta b{font-weight:600;color:var(--ink);}
        .badge-stamp{
            font-family:'Big Shoulders Display',sans-serif;font-weight:700;text-transform:uppercase;
            font-size:.68rem;letter-spacing:.05em;border:1.5px dashed currentColor;border-radius:4px;
            padding:2px 8px;white-space:nowrap;
        }

        .empty{text-align:center;color:var(--slate);padding:30px 0;font-size:.9rem;}

        footer.contact{
            text-align:center;color:var(--slate);font-size:.85rem;margin-top:32px;line-height:1.6;
        }
        footer.contact .brand{
            display:block;font-family:'IBM Plex Mono',monospace;
            letter-spacing:.1em;text-transform:uppercase;font-size:.68rem;margin-top:4px;color:var(--line);
        }

        .stack{display:flex;flex-direction:column;gap:20px;}
    </style>
</head>
<body>
@php
    $trackingSettings = array_merge([
        'show_status' => true,
        'show_region' => true,
        'show_eta' => true,
        'show_progress' => true,
        'show_timeline' => true,
        'show_company_contact' => true,
        'show_vehicle_registration' => false,
        'show_driver_name' => false,
        'show_last_update' => false,
    ], $trackingSettings ?? []);
    $currentTrip = $shipmentOrder->trips
        ->whereNotIn('status', ['completed', 'cancelled'])
        ->sortByDesc('updated_at')
        ->first() ?? $shipmentOrder->trips->sortByDesc('updated_at')->first();
    $statusLabel = $currentTrip?->status_label ?? ($shipmentOrder->trips->isNotEmpty() ? 'Assigned' : 'Preparing');
    $statusBadge = $currentTrip?->status_badge ?? 'secondary';
    $progress = match ($currentTrip?->status) {
        'planned' => 18,
        'in_transit' => 55,
        'arrived' => 78,
        'delivered' => 92,
        'completed' => 100,
        'incident' => 45,
        'cancelled' => 0,
        default => $shipmentOrder->trips->isNotEmpty() ? 25 : 10,
    };
    $originRegion = trim(str($shipmentOrder->origin_location)->before(',')->toString()) ?: $shipmentOrder->origin_location;
    $destinationRegion = trim(str($shipmentOrder->destination_location)->before(',')->toString()) ?: $shipmentOrder->destination_location;
    $currentRegion = match ($currentTrip?->status) {
        'planned' => $originRegion,
        'arrived', 'delivered', 'completed' => $destinationRegion,
        'incident' => 'Service team reviewing route',
        'cancelled' => 'Not moving',
        default => $currentTrip ? 'En route to '.$destinationRegion : 'Preparing at '.$originRegion,
    };
    $customerSteps = [
        ['label' => 'Received', 'done' => true],
        ['label' => 'Loaded', 'done' => $currentTrip !== null],
        ['label' => 'Departed '.$originRegion, 'done' => in_array($currentTrip?->status, ['in_transit', 'arrived', 'delivered', 'completed'], true)],
        ['label' => 'En route to '.$destinationRegion, 'done' => in_array($currentTrip?->status, ['in_transit', 'arrived', 'delivered', 'completed'], true), 'current' => $currentTrip?->status === 'in_transit'],
        ['label' => 'Arrived '.$destinationRegion, 'done' => in_array($currentTrip?->status, ['arrived', 'delivered', 'completed'], true), 'current' => $currentTrip?->status === 'arrived'],
        ['label' => 'Delivered', 'done' => in_array($currentTrip?->status, ['delivered', 'completed'], true)],
    ];
@endphp
<main class="wrap">

    {{-- Ticket header --}}
    <div class="ticket">
        <div class="ticket-strip"></div>
        <div class="ticket-body">
            <div class="carrier-block">
                <div class="carrier-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M17 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/><path d="M11 17h6"/><path d="M6 11h11"/></svg>
                </div>
                <div>
                    <div class="eyebrow">Carrier</div>
                    <div class="carrier-name">{{ $tenant?->name ?? 'Transport Company' }}</div>
                    <div class="carrier-sub">Tracking powered by TruckFlow</div>
                </div>
            </div>
            <div class="order-block">
                <div class="eyebrow">Shipment order</div>
                <div class="order-no">{{ $shipmentOrder->order_number }}</div>
                @if($trackingSettings['show_status'])
                    <div class="stamp bg-{{ $statusBadge }}-lt"><span class="dot"></span>{{ $statusLabel }}</div>
                @endif
            </div>
        </div>
        @if($trackingSettings['show_region'] || $trackingSettings['show_progress'])
            <div class="route">
                <div class="city">{{ $originRegion }}<small>Origin</small></div>
                <div class="track" style="--progress:{{ $trackingSettings['show_progress'] ? $progress : 10 }}%">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M17 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/></svg>
                </div>
                <div class="city" style="text-align:right">{{ $destinationRegion }}<small>Destination</small></div>
            </div>
        @endif
    </div>

    {{-- Progress --}}
    @if($trackingSettings['show_progress'])
    <div class="panel">
        <h2>Shipment progress &middot; {{ $progress }}%</h2>
        <div class="stepper">
            <div class="stepper-fill" style="--fill:{{ $progress }}%"></div>
            @foreach($customerSteps as $step)
                <div class="step {{ !empty($step['done']) ? 'done' : (!empty($step['current']) ? 'current' : '') }}">
                    <div class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="label">{{ $step['label'] }}</div>
                </div>
            @endforeach
        </div>
        @if($trackingSettings['show_region'])
        <div class="note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4"/><path d="M12 16h.01"/><circle cx="12" cy="12" r="9"/></svg>
            <span>Shipment status is refreshed from confirmed trip updates as the load moves through the network. Currently: <strong>{{ $currentRegion }}</strong>.</span>
        </div>
        @endif
    </div>
    @endif

    <div class="grid-2" style="margin-top:20px;">
        {{-- Shipment summary --}}
        <div class="panel">
            <h2>Shipment manifest</h2>
            <div class="field">
                <span class="label">Customer</span>
                <span class="value">{{ $shipmentOrder->customer?->name ?? 'Customer' }}</span>
            </div>
            @if($shipmentOrder->customer?->phone)
                <div class="field">
                    <span class="label">Phone</span>
                    <a class="value" href="tel:{{ $shipmentOrder->customer->phone }}">{{ $shipmentOrder->customer->phone }}</a>
                </div>
            @endif
            <div class="field">
                <span class="label">Goods</span>
                <span class="value">{{ ucfirst($shipmentOrder->cargo_type ?? 'Cargo') }}</span>
            </div>
            <div class="field">
                <span class="label">Measure</span>
                <span class="value">{{ $shipmentOrder->measurement_label }}</span>
            </div>
            @if($shipmentOrder->cargo_description)
                <div class="field">
                    <span class="label">Notes</span>
                    <span class="value muted" style="text-align:right;max-width:62%;">{{ $shipmentOrder->cargo_description }}</span>
                </div>
            @endif
        </div>

        {{-- Current movement --}}
        <div class="panel">
            <h2>Current movement</h2>
            @if($currentTrip)
                <div class="field">
                    <span class="label">Trip</span>
                    <span class="value">{{ $currentTrip->trip_number }}</span>
                </div>
                @if($trackingSettings['show_vehicle_registration'])
                <div class="field">
                    <span class="label">Vehicle</span>
                    <span class="value">{{ $currentTrip->vehicle?->registration_number ?? 'Pending' }}</span>
                </div>
                @endif
                @if($trackingSettings['show_driver_name'])
                    <div class="field">
                        <span class="label">Driver</span>
                        <span class="value">{{ $currentTrip->driver?->name ?? 'Pending' }}</span>
                    </div>
                @endif
                @if($trackingSettings['show_eta'])
                <div class="field">
                    <span class="label">ETA</span>
                    <span class="value">{{ $currentTrip->planned_arrival?->format('M d, H:i') ?? 'Open' }}</span>
                </div>
                @endif
                @if($trackingSettings['show_last_update'])
                <div class="field">
                    <span class="label">Last update</span>
                    <span class="value muted">{{ $currentTrip->last_gps_update_at?->diffForHumans() ?? 'Waiting for driver update' }}</span>
                </div>
                @endif
            @else
                <div class="empty">A truck has not been assigned yet.</div>
            @endif
        </div>
    </div>

    {{-- Timeline --}}
    @if($trackingSettings['show_timeline'])
    <div class="panel" style="margin-top:20px;">
        <h2>Tracking timeline</h2>
        @forelse ($timeline as $event)
            <div class="entry">
                <div class="time">{{ $event['arrival']?->format('M d, H:i') ?? $event['departure']?->format('M d, H:i') ?? $event['planned_arrival']?->format('M d, H:i') ?? 'Pending' }}</div>
                <div class="rail"><div class="dot"></div><div class="line"></div></div>
                <div class="content">
                    <div class="top">
                        <div>
                            <div class="trip">{{ $event['trip_number'] }}</div>
                            <div class="od">{{ $event['origin'] }} &rarr; {{ $event['destination'] }}</div>
                        </div>
                        <span class="badge-stamp bg-{{ $event['status_badge'] }}-lt">{{ $event['status_label'] }}</span>
                    </div>
                    <div class="meta">
                        @if($trackingSettings['show_vehicle_registration'])
                            <span>Vehicle <b>{{ $event['vehicle'] }}</b></span>
                        @endif
                        @if($trackingSettings['show_driver_name'])
                            <span>Driver <b>{{ $event['driver'] }}</b></span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="empty">No trip tracking is available yet.</div>
        @endforelse
    </div>
    @endif

    @if($trackingSettings['show_company_contact'])
    <footer class="contact">
        Need help? Contact {{ $tenant?->name ?? 'the logistics office' }}@if($tenant?->phone) at <a href="tel:{{ $tenant->phone }}">{{ $tenant->phone }}</a>@endif.
        <span class="brand">Powered by TruckFlow</span>
    </footer>
    @endif
</main>
</body>
</html>

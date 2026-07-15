<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BusProfile;
use App\Models\BusSchedule;
use App\Models\CrewMember;
use App\Models\Departure;
use App\Models\DepartureCrewAssignment;
use App\Models\Driver;
use App\Models\SeatLayout;
use App\Models\TransportRoute;
use App\Models\Vehicle;
use App\Services\BusFlow\DepartureGenerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BusFlowSetupController extends Controller
{
    public function index(): View
    {
        $tenantId = $this->tenantId();

        return view('company.owner.busflow-setup.index', [
            'branches' => Branch::where('tenant_id', $tenantId)->orderBy('name')->get(),
            'routes' => TransportRoute::with(['stops.branch', 'originBranch', 'destinationBranch'])->where('tenant_id', $tenantId)->latest()->get(),
            'layouts' => SeatLayout::with('seats')->where('tenant_id', $tenantId)->latest()->get(),
            'vehicles' => Vehicle::where('tenant_id', $tenantId)->whereDoesntHave('busProfile')->where('status', '!=', 'retired')->orderBy('registration_number')->get(),
            'buses' => BusProfile::with(['vehicle', 'defaultSeatLayout'])->where('tenant_id', $tenantId)->latest()->get(),
            'schedules' => BusSchedule::with('transportRoute')->where('tenant_id', $tenantId)->latest()->get(),
            'departures' => Departure::with(['schedule', 'transportRoute', 'busProfile.vehicle', 'seats', 'crewAssignments.crewMember'])->where('tenant_id', $tenantId)->latest('scheduled_departure_at')->limit(60)->get(),
            'drivers' => Driver::where('tenant_id', $tenantId)->where('status', 'active')->orderBy('name')->get(),
            'crewMembers' => CrewMember::with(['driver', 'homeBranch'])->where('tenant_id', $tenantId)->orderBy('name')->get(),
            'serviceClasses' => $this->busflowOptions('service_classes'),
            'amenityOptions' => $this->busflowOptions('amenities'),
        ]);
    }

    public function storeBranch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('branches')->where('tenant_id', $this->tenantId())],
            'name' => ['required', 'string', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email'], 'city' => ['nullable', 'string', 'max:100'], 'address' => ['nullable', 'string'],
        ]);
        Branch::create($data + ['tenant_id' => $this->tenantId(), 'created_by' => auth()->id()]);

        return $this->backTo('branches', 'Branch created. Continue by defining a route.');
    }

    public function storeRoute(Request $request): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('transport_routes')->where('tenant_id', $tenantId)],
            'name' => ['required', 'string', 'max:255'],
            'origin_branch_id' => ['nullable', Rule::exists('branches', 'id')->where('tenant_id', $tenantId)],
            'destination_branch_id' => ['nullable', Rule::exists('branches', 'id')->where('tenant_id', $tenantId)],
            'distance_km' => ['nullable', 'numeric', 'min:0'], 'standard_duration_minutes' => ['nullable', 'integer', 'min:1'],
            'stops' => ['required', 'array', 'min:2'], 'stops.*.name' => ['required', 'string', 'max:255'],
            'stops.*.branch_id' => ['nullable', Rule::exists('branches', 'id')->where('tenant_id', $tenantId)],
            'stops.*.dwell_minutes' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $tenantId) {
            $route = TransportRoute::create(collect($data)->except('stops')->all() + ['tenant_id' => $tenantId, 'created_by' => auth()->id()]);
            $stops = array_values($data['stops']);
            foreach ($stops as $index => $stop) {
                $route->stops()->create([
                    'tenant_id' => $tenantId, 'branch_id' => $stop['branch_id'] ?? null,
                    'stop_order' => $index + 1, 'name' => $stop['name'],
                    'stop_type' => $index === 0 ? 'origin' : ($index === array_key_last($stops) ? 'destination' : 'intermediate'),
                    'dwell_minutes' => $stop['dwell_minutes'] ?? 0,
                ]);
            }
        });

        return $this->backTo('routes', 'Route and ordered stops created.');
    }

    public function storeSeatLayout(Request $request): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('seat_layouts')->where('tenant_id', $tenantId)],
            'row_count' => ['required', 'integer', 'min:1', 'max:30'], 'column_count' => ['required', 'integer', 'min:1', 'max:8'],
            'seats_json' => ['required', 'json'],
        ]);
        $seats = collect(json_decode($data['seats_json'], true))->filter(fn ($seat) => filled($seat['seat_number'] ?? null))->values();
        if ($seats->isEmpty()) {
            throw ValidationException::withMessages(['seats_json' => 'Add at least one sellable seat.']);
        }
        if ($seats->pluck('seat_number')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['seats_json' => 'Seat numbers must be unique.']);
        }

        DB::transaction(function () use ($data, $seats, $tenantId) {
            $layout = SeatLayout::create([
                'tenant_id' => $tenantId, 'name' => $data['name'], 'row_count' => $data['row_count'],
                'column_count' => $data['column_count'], 'seat_count' => $seats->count(), 'created_by' => auth()->id(),
            ]);
            $layout->seats()->createMany($seats->map(fn ($seat) => [
                'tenant_id' => $tenantId, 'seat_number' => $seat['seat_number'], 'row' => $seat['row'], 'column' => $seat['column'],
                'seat_type' => $seat['seat_type'] ?? 'standard', 'is_sellable' => (bool) ($seat['is_sellable'] ?? true),
            ])->all());
        });

        return $this->backTo('layouts', 'Seat layout saved. It can now be assigned to a bus.');
    }

    public function storeBusProfile(Request $request): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where('tenant_id', $tenantId), Rule::unique('bus_profiles')],
            'default_seat_layout_id' => ['required', Rule::exists('seat_layouts', 'id')->where('tenant_id', $tenantId)],
            'fleet_number' => ['nullable', 'string', 'max:50', Rule::unique('bus_profiles')->where('tenant_id', $tenantId)],
            'service_class' => ['required', Rule::in(array_keys($this->busflowOptions('service_classes')))], 'passenger_capacity' => ['required', 'integer', 'min:1'],
            'cargo_capacity_kg' => ['nullable', 'numeric', 'min:0'], 'amenities' => ['nullable', 'array'], 'amenities.*' => ['string', Rule::in(array_keys($this->busflowOptions('amenities')))],
        ]);
        $layout = SeatLayout::where('tenant_id', $tenantId)->withCount(['seats' => fn ($q) => $q->where('is_sellable', true)])->findOrFail($data['default_seat_layout_id']);
        if ($layout->seats_count > $data['passenger_capacity']) {
            return back()->withErrors(['passenger_capacity' => 'Passenger capacity cannot be lower than the sellable seats in the layout.'])->withInput();
        }
        BusProfile::create($data + ['tenant_id' => $tenantId]);

        return $this->backTo('buses', 'Bus profile created.');
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'transport_route_id' => ['required', Rule::exists('transport_routes', 'id')->where('tenant_id', $tenantId)],
            'code' => ['required', 'string', 'max:40', Rule::unique('bus_schedules')->where('tenant_id', $tenantId)],
            'name' => ['required', 'string', 'max:255'], 'departure_time' => ['required', 'date_format:H:i'],
            'expected_duration_minutes' => ['required', 'integer', 'min:1'], 'service_class' => ['required', Rule::in(array_keys($this->busflowOptions('service_classes')))],
            'operating_days' => ['required', 'array', 'min:1'], 'operating_days.*' => ['required', Rule::in(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'])],
            'effective_from' => ['required', 'date'], 'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'base_fare' => ['required', 'numeric', 'min:0'], 'booking_close_minutes_before' => ['required', 'integer', 'min:0'],
        ]);
        BusSchedule::create($data + ['tenant_id' => $tenantId, 'currency' => 'TZS', 'created_by' => auth()->id()]);

        return $this->backTo('schedules', 'Recurring schedule created.');
    }

    public function generateDeparture(Request $request, DepartureGenerationService $service): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'bus_schedule_id' => ['required', Rule::exists('bus_schedules', 'id')->where('tenant_id', $tenantId)],
            'bus_profile_id' => ['required', Rule::exists('bus_profiles', 'id')->where('tenant_id', $tenantId)],
            'service_date' => ['required', 'date'],
        ]);
        $schedule = BusSchedule::where('tenant_id', $tenantId)->findOrFail($data['bus_schedule_id']);
        $bus = BusProfile::where('tenant_id', $tenantId)->findOrFail($data['bus_profile_id']);

        try {
            $departure = $service->generate($schedule, $data['service_date'], $bus, auth()->id());
        } catch (\DomainException $exception) {
            return back()->withErrors(['service_date' => $exception->getMessage()])->withInput();
        }

        return $this->backTo('departures', "Departure {$departure->departure_number} is ready with {$departure->seats->count()} seats.");
    }

    public function updateDepartureStatus(Request $request, Departure $departure): RedirectResponse
    {
        $this->ensureTenant($departure);
        $data = $request->validate(['status' => ['required', Rule::in(['planned','open_for_booking','assigned','ready','boarding','departed','en_route','arriving','arrived','operationally_closed','financially_reconciled','cancelled'])]]);
        $departure->update($data);

        return $this->backTo('departures', 'Departure status updated.');
    }

    public function storeCrewMember(Request $request): RedirectResponse
    {
        $tenantId = $this->tenantId();
        $data = $request->validate([
            'driver_id' => ['nullable', Rule::exists('drivers', 'id')->where('tenant_id', $tenantId), Rule::unique('crew_members')->where('tenant_id', $tenantId)],
            'home_branch_id' => ['nullable', Rule::exists('branches', 'id')->where('tenant_id', $tenantId)],
            'employee_number' => ['required', 'string', 'max:50', Rule::unique('crew_members')->where('tenant_id', $tenantId)],
            'name' => ['required', 'string', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'],
            'primary_role' => ['required', Rule::in(['primary_driver','assistant_driver','conductor','hostess','inspector','relief_crew'])],
            'qualified_roles' => ['nullable', 'array'], 'qualified_roles.*' => ['string', 'max:40'],
        ]);
        CrewMember::create($data + ['tenant_id' => $tenantId, 'created_by' => auth()->id()]);

        return $this->backTo('crew', 'Crew member created.');
    }

    public function assignCrew(Request $request, Departure $departure): RedirectResponse
    {
        $this->ensureTenant($departure);
        $data = $request->validate([
            'crew_member_id' => ['required', Rule::exists('crew_members', 'id')->where('tenant_id', $this->tenantId())],
            'role' => ['required', Rule::in(['primary_driver','assistant_driver','conductor','hostess','inspector','relief_crew'])],
        ]);
        $conflict = DepartureCrewAssignment::where('tenant_id', $this->tenantId())->where('crew_member_id', $data['crew_member_id'])
            ->whereHas('departure', fn ($q) => $q->where('id', '!=', $departure->id)->whereNotIn('status', ['cancelled','financially_reconciled'])
                ->where('scheduled_departure_at', '<', $departure->scheduled_arrival_at ?? $departure->scheduled_departure_at->addDay())
                ->where(fn ($q) => $q->whereNull('scheduled_arrival_at')->orWhere('scheduled_arrival_at', '>', $departure->scheduled_departure_at)))
            ->exists();
        if ($conflict) return back()->withErrors(['crew_member_id' => 'This crew member is assigned to an overlapping departure.']);

        DepartureCrewAssignment::updateOrCreate(
            ['departure_id' => $departure->id, 'crew_member_id' => $data['crew_member_id']],
            $data + ['tenant_id' => $this->tenantId(), 'assigned_by' => auth()->id(), 'status' => 'assigned']
        );

        return $this->backTo('crew', 'Crew assigned to departure.');
    }

    private function tenantId(): string { abort_unless(auth()->user()?->tenant_id, 403); return auth()->user()->tenant_id; }
    private function busflowOptions(string $key): array
    {
        $defaults = $key === 'service_classes'
            ? ['standard' => 'Standard', 'semi_luxury' => 'Semi Luxury', 'luxury' => 'Luxury', 'vip' => 'VIP']
            : ['ac' => 'Air conditioning', 'wifi' => 'Wi-Fi', 'usb' => 'USB charging', 'toilet' => 'Toilet', 'refreshments' => 'Refreshments'];

        return auth()->user()->tenant?->settings['busflow'][$key] ?? $defaults;
    }
    private function ensureTenant($model): void { abort_unless($model->tenant_id === $this->tenantId(), 404); }
    private function backTo(string $section, string $message): RedirectResponse { return redirect()->route('owner.busflow-setup.index', ['section' => $section])->with('success', $message); }
}

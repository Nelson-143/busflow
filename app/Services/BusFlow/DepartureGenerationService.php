<?php

namespace App\Services\BusFlow;

use App\Models\BusProfile;
use App\Models\BusSchedule;
use App\Models\Departure;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DepartureGenerationService
{
    public function generate(
        BusSchedule $schedule,
        CarbonInterface|string $serviceDate,
        BusProfile $busProfile,
        ?string $createdBy = null
    ): Departure {
        $date = $serviceDate instanceof CarbonInterface
            ? CarbonImmutable::instance($serviceDate)->startOfDay()
            : CarbonImmutable::parse($serviceDate)->startOfDay();

        return DB::transaction(function () use ($schedule, $date, $busProfile, $createdBy) {
            /** @var BusSchedule $lockedSchedule */
            $lockedSchedule = BusSchedule::query()
                ->with('transportRoute')
                ->lockForUpdate()
                ->findOrFail($schedule->getKey());

            $existing = Departure::query()
                ->where('bus_schedule_id', $lockedSchedule->id)
                ->whereDate('service_date', $date)
                ->first();

            if ($existing) {
                return $existing->load(['seats', 'busProfile.vehicle', 'seatLayout']);
            }

            $this->validateScheduleDate($lockedSchedule, $date);
            $busProfile->refresh();
            $this->validateBusProfile($lockedSchedule, $busProfile);

            $layout = $busProfile->defaultSeatLayout()->with('seats')->first();
            if (! $layout) {
                throw new DomainException('The selected bus does not have a default seat layout.');
            }

            $sellableSeats = $layout->seats->where('is_sellable', true)->values();
            if ($sellableSeats->isEmpty()) {
                throw new DomainException('The selected seat layout does not contain any sellable seats.');
            }
            if ($sellableSeats->count() > $busProfile->passenger_capacity) {
                throw new DomainException('The seat layout exceeds the selected bus passenger capacity.');
            }

            $scheduledDeparture = $this->atTime($date, $lockedSchedule->departure_time);
            $scheduledArrival = $lockedSchedule->expected_duration_minutes
                ? $scheduledDeparture->addMinutes($lockedSchedule->expected_duration_minutes)
                : ($lockedSchedule->expected_arrival_time
                    ? $this->arrivalAt($date, $lockedSchedule->departure_time, $lockedSchedule->expected_arrival_time)
                    : null);

            $busConflict = Departure::query()
                ->where('tenant_id', $lockedSchedule->tenant_id)
                ->where('bus_profile_id', $busProfile->id)
                ->whereNotIn('status', ['cancelled', 'financially_reconciled'])
                ->where('scheduled_departure_at', '<', $scheduledArrival ?? $scheduledDeparture->addDay())
                ->where(function ($query) use ($scheduledDeparture) {
                    $query->whereNull('scheduled_arrival_at')
                        ->orWhere('scheduled_arrival_at', '>', $scheduledDeparture);
                })
                ->exists();

            if ($busConflict) {
                throw new DomainException('The selected bus is already assigned to an overlapping departure.');
            }

            $departure = Departure::create([
                'tenant_id' => $lockedSchedule->tenant_id,
                'bus_schedule_id' => $lockedSchedule->id,
                'transport_route_id' => $lockedSchedule->transport_route_id,
                'bus_profile_id' => $busProfile->id,
                'seat_layout_id' => $layout->id,
                'departure_number' => $this->departureNumber($lockedSchedule, $date),
                'service_date' => $date,
                'scheduled_departure_at' => $scheduledDeparture,
                'scheduled_arrival_at' => $scheduledArrival,
                'booking_opens_at' => $lockedSchedule->booking_open_minutes_before
                    ? $scheduledDeparture->subMinutes($lockedSchedule->booking_open_minutes_before)
                    : null,
                'booking_closes_at' => $scheduledDeparture->subMinutes($lockedSchedule->booking_close_minutes_before),
                'status' => 'planned',
                'base_fare' => $lockedSchedule->base_fare,
                'currency' => $lockedSchedule->currency,
                'seat_capacity' => $sellableSeats->count(),
                'parcel_capacity_kg' => $busProfile->cargo_capacity_kg,
                'created_by' => $createdBy,
            ]);

            $now = now();
            $departure->seats()->insert($sellableSeats->map(fn ($seat) => [
                'id' => (string) Str::uuid(),
                'tenant_id' => $departure->tenant_id,
                'departure_id' => $departure->id,
                'seat_layout_seat_id' => $seat->id,
                'seat_number' => $seat->seat_number,
                'seat_type' => $seat->seat_type,
                'price_zone' => $seat->price_zone,
                'fare' => $lockedSchedule->base_fare,
                'currency' => $lockedSchedule->currency,
                'status' => 'available',
                'created_at' => $now,
                'updated_at' => $now,
            ])->all());

            return $departure->load(['seats', 'busProfile.vehicle', 'seatLayout', 'transportRoute.stops']);
        });
    }

    private function validateScheduleDate(BusSchedule $schedule, CarbonImmutable $date): void
    {
        if (! $schedule->is_active) {
            throw new DomainException('The selected schedule is inactive.');
        }
        if ($date->lt($schedule->effective_from->startOfDay())) {
            throw new DomainException('The service date is before the schedule becomes effective.');
        }
        if ($schedule->effective_until && $date->gt($schedule->effective_until->startOfDay())) {
            throw new DomainException('The service date is after the schedule expires.');
        }

        $names = [strtolower($date->format('l')), strtolower($date->format('D'))];
        $operates = collect($schedule->operating_days)->contains(function ($day) use ($date, $names) {
            return is_numeric($day)
                ? (int) $day === $date->dayOfWeekIso
                : in_array(strtolower(trim((string) $day)), $names, true);
        });

        if (! $operates) {
            throw new DomainException('The schedule does not operate on the selected service date.');
        }
    }

    private function validateBusProfile(BusSchedule $schedule, BusProfile $busProfile): void
    {
        if ($busProfile->tenant_id !== $schedule->tenant_id) {
            throw new DomainException('The selected bus belongs to a different operator.');
        }
        if (! $busProfile->is_active) {
            throw new DomainException('The selected bus profile is inactive.');
        }
    }

    private function atTime(CarbonImmutable $date, string $time): CarbonImmutable
    {
        return $date->setTimeFromTimeString($time);
    }

    private function arrivalAt(CarbonImmutable $date, string $departureTime, string $arrivalTime): CarbonImmutable
    {
        $departure = $this->atTime($date, $departureTime);
        $arrival = $this->atTime($date, $arrivalTime);

        return $arrival->lte($departure) ? $arrival->addDay() : $arrival;
    }

    private function departureNumber(BusSchedule $schedule, CarbonImmutable $date): string
    {
        return Str::upper(Str::slug($schedule->code, '')).'-'.$date->format('Ymd');
    }
}

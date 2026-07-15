<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departure extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'bus_schedule_id', 'transport_route_id', 'bus_profile_id', 'seat_layout_id', 'trip_id', 'departure_number', 'service_date', 'scheduled_departure_at', 'scheduled_arrival_at', 'booking_opens_at', 'booking_closes_at', 'status', 'base_fare', 'currency', 'seat_capacity', 'parcel_capacity_kg', 'cancellation_reason', 'operating_notes', 'created_by'];
    protected $casts = ['service_date' => 'date', 'scheduled_departure_at' => 'datetime', 'scheduled_arrival_at' => 'datetime', 'booking_opens_at' => 'datetime', 'booking_closes_at' => 'datetime', 'base_fare' => 'decimal:2', 'seat_capacity' => 'integer', 'parcel_capacity_kg' => 'decimal:2', 'operating_notes' => 'array'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function schedule() { return $this->belongsTo(BusSchedule::class, 'bus_schedule_id'); }
    public function transportRoute() { return $this->belongsTo(TransportRoute::class); }
    public function busProfile() { return $this->belongsTo(BusProfile::class); }
    public function seatLayout() { return $this->belongsTo(SeatLayout::class); }
    public function trip() { return $this->belongsTo(Trip::class); }
    public function seats() { return $this->hasMany(DepartureSeat::class); }
    public function crewAssignments() { return $this->hasMany(DepartureCrewAssignment::class); }
    public function crewMembers() { return $this->belongsToMany(CrewMember::class, 'departure_crew_assignments')->withPivot(['role', 'status', 'reported_at', 'released_at'])->withTimestamps(); }
}

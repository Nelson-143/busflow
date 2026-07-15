<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusSchedule extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'transport_route_id', 'code', 'name', 'departure_time', 'expected_arrival_time', 'expected_duration_minutes', 'service_class', 'operating_days', 'effective_from', 'effective_until', 'base_fare', 'currency', 'booking_open_minutes_before', 'booking_close_minutes_before', 'is_active', 'created_by'];
    protected $casts = ['expected_duration_minutes' => 'integer', 'operating_days' => 'array', 'effective_from' => 'date', 'effective_until' => 'date', 'base_fare' => 'decimal:2', 'booking_open_minutes_before' => 'integer', 'booking_close_minutes_before' => 'integer', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function transportRoute() { return $this->belongsTo(TransportRoute::class); }
    public function departures() { return $this->hasMany(Departure::class); }
}

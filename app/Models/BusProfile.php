<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusProfile extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'vehicle_id', 'default_seat_layout_id', 'fleet_number', 'service_class', 'passenger_capacity', 'cargo_capacity_kg', 'cargo_capacity_m3', 'amenities', 'operating_settings', 'is_active'];
    protected $casts = ['passenger_capacity' => 'integer', 'cargo_capacity_kg' => 'decimal:2', 'cargo_capacity_m3' => 'decimal:3', 'amenities' => 'array', 'operating_settings' => 'array', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function defaultSeatLayout() { return $this->belongsTo(SeatLayout::class, 'default_seat_layout_id'); }
    public function departures() { return $this->hasMany(Departure::class); }
}

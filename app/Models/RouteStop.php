<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class RouteStop extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'transport_route_id', 'branch_id', 'stop_order', 'name', 'stop_type', 'address', 'latitude', 'longitude', 'minutes_from_origin', 'dwell_minutes', 'allows_passenger_boarding', 'allows_passenger_dropoff', 'allows_parcel_loading', 'allows_parcel_unloading'];
    protected $casts = ['stop_order' => 'integer', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'minutes_from_origin' => 'integer', 'dwell_minutes' => 'integer', 'allows_passenger_boarding' => 'boolean', 'allows_passenger_dropoff' => 'boolean', 'allows_parcel_loading' => 'boolean', 'allows_parcel_unloading' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function transportRoute() { return $this->belongsTo(TransportRoute::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
}

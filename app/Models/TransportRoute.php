<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransportRoute extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'code', 'name', 'origin_branch_id', 'destination_branch_id', 'distance_km', 'standard_duration_minutes', 'expected_fuel_litres', 'operating_days', 'restrictions', 'is_active', 'created_by'];
    protected $casts = ['distance_km' => 'decimal:2', 'standard_duration_minutes' => 'integer', 'expected_fuel_litres' => 'decimal:2', 'operating_days' => 'array', 'restrictions' => 'array', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function originBranch() { return $this->belongsTo(Branch::class, 'origin_branch_id'); }
    public function destinationBranch() { return $this->belongsTo(Branch::class, 'destination_branch_id'); }
    public function stops() { return $this->hasMany(RouteStop::class)->orderBy('stop_order'); }
    public function schedules() { return $this->hasMany(BusSchedule::class); }
    public function departures() { return $this->hasMany(Departure::class); }
}

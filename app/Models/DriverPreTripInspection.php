<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverPreTripInspection extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'trip_id',
        'driver_id',
        'walkaround_photos',
        'tire_pressures',
        'safety_checks',
        'fluid_light_checks',
        'starting_odometer',
        'fuel_level_percent',
        'gps_lat',
        'gps_lng',
        'notes',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'walkaround_photos' => 'array',
        'tire_pressures' => 'array',
        'safety_checks' => 'array',
        'fluid_light_checks' => 'array',
        'starting_odometer' => 'decimal:2',
        'fuel_level_percent' => 'integer',
        'gps_lat' => 'decimal:8',
        'gps_lng' => 'decimal:8',
        'submitted_at' => 'datetime',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}

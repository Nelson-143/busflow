<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GpsTrackingLog extends Model
{
    use HasFactory;

    protected $table = 'gps_tracking_logs';

    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id', 'trip_id', 'vehicle_id', 'lat', 'lng', 'speed_kmh',
        'heading', 'altitude', 'accuracy_meters', 'recorded_at', 'received_at'
    ];

    protected $casts = [
        'id' => 'string',
        'trip_id' => 'string',
        'vehicle_id' => 'string',
        'lat' => 'decimal:8',
        'lng' => 'decimal:8',
        'speed_kmh' => 'decimal:2',
        'heading' => 'decimal:2',
        'altitude' => 'decimal:2',
        'accuracy_meters' => 'decimal:2',
        'recorded_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    // Relationships
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}

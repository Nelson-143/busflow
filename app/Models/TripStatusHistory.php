<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'trip_status_history';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'trip_id', 'status', 'changed_by_user_id', 'changed_by_driver_id',
        'source', 'geofence_id', 'location_lat', 'location_lng', 'notes'
    ];

    protected $casts = [
        'id' => 'string',
        'trip_id' => 'string',
        'changed_by_user_id' => 'string',
        'changed_by_driver_id' => 'string',
        'geofence_id' => 'string',
        'location_lat' => 'decimal:8',
        'location_lng' => 'decimal:8',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function changedByUser()
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }

    public function changedByDriver()
    {
        return $this->belongsTo(Driver::class, 'changed_by_driver_id');
    }
}

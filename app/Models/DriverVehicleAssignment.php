<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverVehicleAssignment extends Model
{
    use HasFactory;

    protected $table = 'driver_vehicle_assignments';

    protected $with = ['vehicle'];


    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'driver_id', 'vehicle_id', 'trip_id',
        'assigned_at', 'assigned_by', 'unassigned_at',
        'unassigned_by', 'unassigned_reason'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'driver_id' => 'string',
        'vehicle_id' => 'string',
        'trip_id' => 'string',
        'assigned_at' => 'datetime',
        'unassigned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function unassignedBy()
    {
        return $this->belongsTo(User::class, 'unassigned_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('unassigned_at');
    }
}

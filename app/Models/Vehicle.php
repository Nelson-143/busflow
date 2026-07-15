<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vehicles';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'registration_number', 'image_url', 'chassis_number',
        'type', 'trailer_vehicle_id', 'make', 'model', 'color', 'year', 'capacity_kg', 'tire_capacity',
        'fuel_type', 'fuel_capacity_liters', 'status', 'ownership_type', 'purchase_price',
        'acquired_at', 'current_odometer_km', 'last_service_odometer', 'service_interval_km',
        'current_location', 'available_from', 'home_base', 'location_source',
        'next_service_odometer', 'maintenance_lockout', 'maintenance_lockout_reason',
        'retired_at', 'retirement_reason',
        'gps_device_id', 'insurance_expiry', 'registration_expiry',
        'last_maintenance_at', 'next_maintenance_at', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'capacity_kg' => 'decimal:2',
        'fuel_capacity_liters' => 'decimal:2',
        'current_odometer_km' => 'decimal:2',
        'available_from' => 'datetime',
        'last_service_odometer' => 'decimal:2',
        'next_service_odometer' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'tire_capacity' => 'integer',
        'service_interval_km' => 'integer',
        'maintenance_lockout' => 'boolean',
        'acquired_at' => 'date',
        'retired_at' => 'date',
        'year' => 'integer',
        'insurance_expiry' => 'date',
        'registration_expiry' => 'date',
        'last_maintenance_at' => 'datetime',
        'next_maintenance_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function documents()
    {
        return $this->hasMany(VehicleDocument::class);
    }

    public function trailer()
    {
        return $this->belongsTo(Vehicle::class, 'trailer_vehicle_id');
    }

    public function towingVehicles()
    {
        return $this->hasMany(Vehicle::class, 'trailer_vehicle_id');
    }

    public function assets()
    {
        return $this->hasMany(VehicleAsset::class);
    }

    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function installedParts()
    {
        return $this->hasMany(VehiclePart::class);
    }

    public function sparePartMovements()
    {
        return $this->hasMany(SparePartMovement::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function getServiceRemainingKmAttribute(): ?float
    {
        if ($this->next_service_odometer === null) {
            return null;
        }

        return (float) $this->next_service_odometer - (float) $this->current_odometer_km;
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function busProfile()
    {
        return $this->hasOne(BusProfile::class);
    }

    public function driverAssignments()
    {
        return $this->hasMany(DriverVehicleAssignment::class);
    }

    public function currentDriver()
    {
        return $this->hasOne(DriverVehicleAssignment::class)
            ->whereNull('unassigned_at')
            ->with(['driver', 'vehicle', 'trip']);
    }

    public function gpsLogs()
    {
        return $this->hasMany(GpsTrackingLog::class);
    }

    // Accessors
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'available' => 'success',
            'in_use' => 'warning',
            'out_of_service' => 'danger',
            'maintenance' => 'danger',
            'retired' => 'secondary',
            default => 'info',
        };
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeNeedsMaintenance($query)
    {
        return $query->where('next_maintenance_at', '<=', now());
    }

    public function scopeInsuranceExpiringSoon($query, $days = 30)
    {
        return $query->where('insurance_expiry', '<=', now()->addDays($days));
    }
}

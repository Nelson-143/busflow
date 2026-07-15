<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParcelManifest extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'manifest_number', 'origin_location',
        'destination_location', 'vehicle_id', 'driver_id', 'trip_id',
        'status', 'expected_packages', 'closed_at', 'closed_by',
        'notes', 'created_by',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    public function waybills()
    {
        return $this->belongsToMany(Waybill::class, 'manifest_waybills')->withTimestamps();
    }

    public function shipmentOrders()
    {
        return $this->belongsToMany(ShipmentOrder::class, 'manifest_shipment_orders')->withTimestamps();
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function getCanDispatchAttribute(): bool
    {
        return $this->status === 'closed' && !$this->trip_id;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'open' => 'info',
            'loading' => 'warning',
            'closed' => 'success',
            'dispatched' => 'primary',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $with = [
        'enterprise',
        'pickupStop',
        'dropoffStop',
        'shipmentOrder.customer',
    ];

    protected $fillable = [
        'id',
        'tenant_id',
        'trip_id',
        'pickup_stop_id',
        'dropoff_stop_id',
        'shipment_order_id',
        'waybill_id',
        'consignment_number',
        'cargo_owner_type',
        'enterprise_id',
        'purchase_order_number',
        'individual_name',
        'individual_phone',
        'individual_email',
        'consignee_name',
        'consignee_phone',
        'consignee_address',
        'description',
        'weight_kg',
        'volume_cbm',
        'quantity_units',
        'declared_value',
        'freight_charge',
        'currency',
        'payment_status',
        'tracking_number',
        'status',
    ];

    protected $casts = [
        'tenant_id' => 'string',
        'trip_id' => 'string',
        'pickup_stop_id' => 'string',
        'dropoff_stop_id' => 'string',
        'weight_kg' => 'decimal:2',
        'volume_cbm' => 'decimal:2',
        'declared_value' => 'decimal:2',
        'freight_charge' => 'decimal:2',
        'quantity_units' => 'integer',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function pickupStop()
    {
        return $this->belongsTo(TripStop::class, 'pickup_stop_id');
    }

    public function dropoffStop()
    {
        return $this->belongsTo(TripStop::class, 'dropoff_stop_id');
    }

    public function shipmentOrder()
    {
        return $this->belongsTo(ShipmentOrder::class);
    }

    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }

    public function enterprise()
    {
        return $this->belongsTo(Customer::class, 'enterprise_id');
    }

    public function getOwnerNameAttribute(): string
    {
        return $this->cargo_owner_type === 'enterprise'
            ? ($this->enterprise?->name ?? 'Enterprise customer')
            : ($this->individual_name ?? 'Individual shipper');
    }

    public function getOwnerTypeLabelAttribute(): string
    {
        return $this->cargo_owner_type === 'enterprise' ? 'Enterprise' : 'Individual';
    }
}

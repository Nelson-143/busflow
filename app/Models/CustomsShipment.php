<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomsShipment extends Model
{
    use HasFactory;

    protected $table = 'customs_shipments';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'customs_clearance_id', 'shipment_order_id', 'weight_kg',
        'declared_value', 'duty_share'
    ];

    protected $casts = [
        'id' => 'string',
        'customs_clearance_id' => 'string',
        'shipment_order_id' => 'string',
        'weight_kg' => 'decimal:2',
        'declared_value' => 'decimal:2',
        'duty_share' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customsClearance()
    {
        return $this->belongsTo(CustomsClearance::class);
    }

    public function shipmentOrder()
    {
        return $this->belongsTo(ShipmentOrder::class);
    }
}

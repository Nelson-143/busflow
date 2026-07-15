<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShipmentOrderStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'shipment_order_status_history';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'shipment_order_id', 'status', 'source', 'notes'
    ];

    protected $casts = [
        'id' => 'string',
        'shipment_order_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function shipmentOrder()
    {
        return $this->belongsTo(ShipmentOrder::class);
    }
}

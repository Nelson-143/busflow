<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopPurchaseOrderItem extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'workshop_purchase_order_id', 'spare_part_id',
        'item_name', 'part_number', 'quantity_ordered', 'quantity_received',
        'unit_cost', 'total_cost', 'notes',
    ];

    protected $casts = [
        'quantity_ordered' => 'integer',
        'quantity_received' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(WorkshopPurchaseOrder::class, 'workshop_purchase_order_id');
    }

    public function part()
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }

    public function getPendingQuantityAttribute(): int
    {
        return max(0, $this->quantity_ordered - $this->quantity_received);
    }
}

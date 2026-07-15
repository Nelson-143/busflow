<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SparePart extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'part_number', 'name', 'category', 'brand',
        'compatible_vehicles', 'current_stock', 'reserved_stock', 'reorder_level',
        'unit_cost', 'last_purchase_date', 'last_purchase_cost', 'supplier_name',
        'supplier_contact', 'is_active', 'created_by',
    ];

    protected $casts = [
        'compatible_vehicles' => 'array',
        'current_stock' => 'integer',
        'reserved_stock' => 'integer',
        'reorder_level' => 'integer',
        'unit_cost' => 'decimal:2',
        'last_purchase_date' => 'date',
        'last_purchase_cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function movements()
    {
        return $this->hasMany(SparePartMovement::class);
    }

    public function vehicleParts()
    {
        return $this->hasMany(VehiclePart::class);
    }

    public function requestItems()
    {
        return $this->hasMany(WorkshopRequestItem::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(WorkshopPurchaseOrderItem::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= $this->reorder_level;
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, $this->current_stock - $this->reserved_stock);
    }
}

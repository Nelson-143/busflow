<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryItem extends Model
{
    use HasFactory;

    protected $table = 'inventory_items';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'warehouse_id', 'storage_zone_id',
        'storage_location_id', 'entity_type', 'entity_id', 'sku', 'name',
        'description', 'declared_value', 'quantity_on_hand',
        'quantity_reserved', 'unit', 'batch_number', 'expiry_date',
        'manufacture_date', 'location_in_warehouse', 'status',
        'received_at', 'stored_at', 'picked_at', 'loaded_at',
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'warehouse_id' => 'string',
        'storage_zone_id' => 'string',
        'storage_location_id' => 'string',
        'declared_value' => 'decimal:2',
        'quantity_on_hand' => 'decimal:2',
        'quantity_reserved' => 'decimal:2',
        'expiry_date' => 'date',
        'manufacture_date' => 'date',
        'received_at' => 'datetime',
        'stored_at' => 'datetime',
        'picked_at' => 'datetime',
        'loaded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function zone()
    {
        return $this->belongsTo(StorageZone::class, 'storage_zone_id');
    }

    public function location()
    {
        return $this->belongsTo(StorageLocation::class, 'storage_location_id');
    }

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function cycleCountItems()
    {
        return $this->hasMany(CycleCountItem::class);
    }

    public function writeOffRequests()
    {
        return $this->hasMany(InventoryWriteOffRequest::class);
    }


    // Accessors
    public function getAvailableQuantityAttribute(): float
    {
        return $this->quantity_on_hand - $this->quantity_reserved;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date <= now()->addDays(30);
    }

    // Scopes
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->whereRaw('quantity_on_hand - quantity_reserved <= ?', [$threshold]);
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    public function scopeBySku($query, $sku)
    {
        return $query->where('sku', $sku);
    }
}

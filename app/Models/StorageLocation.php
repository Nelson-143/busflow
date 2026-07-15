<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StorageLocation extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'warehouse_id',
        'storage_zone_id',
        'location_code',
        'barcode',
        'type',
        'is_occupied',
        'current_inventory_item_id',
    ];

    protected $casts = [
        'is_occupied' => 'boolean',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function zone()
    {
        return $this->belongsTo(StorageZone::class, 'storage_zone_id');
    }

    public function currentInventoryItem()
    {
        return $this->belongsTo(InventoryItem::class, 'current_inventory_item_id');
    }
}

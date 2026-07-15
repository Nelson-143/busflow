<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CycleCountItem extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'cycle_count_id',
        'inventory_item_id',
        'expected_quantity',
        'counted_quantity',
        'difference',
        'reason',
        'adjusted',
    ];

    protected $casts = [
        'expected_quantity' => 'decimal:2',
        'counted_quantity' => 'decimal:2',
        'difference' => 'decimal:2',
        'adjusted' => 'boolean',
    ];

    public function cycleCount()
    {
        return $this->belongsTo(CycleCount::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}

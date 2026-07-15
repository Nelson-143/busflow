<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StorageZone extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'warehouse_id',
        'name',
        'type',
        'capacity',
        'current_occupancy',
        'temperature_min',
        'temperature_max',
        'barcode_scanning',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'current_occupancy' => 'integer',
        'temperature_min' => 'decimal:2',
        'temperature_max' => 'decimal:2',
        'barcode_scanning' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function locations()
    {
        return $this->hasMany(StorageLocation::class);
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function coldStorageLogs()
    {
        return $this->hasMany(ColdStorageLog::class);
    }

    public function getUtilizationPercentAttribute(): int
    {
        if ($this->capacity <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->current_occupancy / $this->capacity) * 100));
    }

    public function getTypeLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->type));
    }
}

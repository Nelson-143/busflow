<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'warehouses';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'name', 'location', 'lat', 'lng', 'manager_id',
        'capacity_pallets', 'capacity_parcels', 'settings',
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'manager_id' => 'string',
        'lat' => 'decimal:8',
        'lng' => 'decimal:8',
        'capacity_pallets' => 'integer',
        'capacity_parcels' => 'integer',
        'settings' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function zones()
    {
        return $this->hasMany(StorageZone::class);
    }

    public function locations()
    {
        return $this->hasMany(StorageLocation::class);
    }

    public function cycleCounts()
    {
        return $this->hasMany(CycleCount::class);
    }

    public function writeOffRequests()
    {
        return $this->hasMany(InventoryWriteOffRequest::class);
    }

    public function getUtilizationPercentAttribute(): int
    {
        $capacity = max(1, (int) $this->capacity_parcels + (int) $this->capacity_pallets);
        $occupied = (int) $this->zones()->sum('current_occupancy');

        return min(100, (int) round(($occupied / $capacity) * 100));
    }
}

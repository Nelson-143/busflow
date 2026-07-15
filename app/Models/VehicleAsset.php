<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'vehicle_id', 'category', 'name', 'serial_number',
        'position', 'manufacturer', 'model', 'installed_at',
        'installed_odometer_km', 'expected_lifespan_km', 'expected_lifespan_months',
        'purchase_price', 'removed_at', 'removed_odometer_km', 'condition',
        'failure_reason', 'failure_notes', 'fraud_flag', 'status', 'notes', 'created_by',
    ];

    protected $casts = [
        'installed_at' => 'date',
        'installed_odometer_km' => 'decimal:2',
        'expected_lifespan_km' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'removed_at' => 'date',
        'removed_odometer_km' => 'decimal:2',
        'fraud_flag' => 'boolean',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function events()
    {
        return $this->hasMany(VehicleAssetEvent::class);
    }

    public function getDistanceUsedKmAttribute(): float
    {
        $current = $this->removed_odometer_km ?? $this->vehicle?->current_odometer_km ?? 0;

        return max(0, (float) $current - (float) ($this->installed_odometer_km ?? 0));
    }

    public function getWearPercentageAttribute(): float
    {
        if (!$this->expected_lifespan_km) {
            return 0;
        }

        return min(100, round(($this->distance_used_km / (float) $this->expected_lifespan_km) * 100, 1));
    }

    public function getRemainingKmAttribute(): ?float
    {
        if (!$this->expected_lifespan_km) {
            return null;
        }

        return max(0, (float) $this->expected_lifespan_km - $this->distance_used_km);
    }
}

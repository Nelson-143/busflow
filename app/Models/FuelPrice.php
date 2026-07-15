<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FuelPrice extends Model
{
    use HasFactory;

    protected $table = 'fuel_prices';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'region', 'fuel_type', 'price_per_liter',
        'recorded_at', 'source'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'price_per_liter' => 'decimal:2',
        'recorded_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // Scopes
    public function scopeLatest($query)
    {
        return $query->orderBy('recorded_at', 'desc');
    }

    // Get current fuel price for a region
    public static function getCurrentPrice(string $tenantId, string $region, string $fuelType = 'diesel'): ?float
    {
        $price = self::where('tenant_id', $tenantId)
            ->where('region', $region)
            ->where('fuel_type', $fuelType)
            ->latest('recorded_at')
            ->first();

        return $price?->price_per_liter;
    }
}

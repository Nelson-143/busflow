<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RateCard extends Model
{
    use HasFactory;

    protected $table = 'rate_cards';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'customer_id', 'origin_region', 'destination_region',
        'cargo_type', 'rate_per_kg', 'rate_per_km', 'fuel_surcharge_percent',
        'min_charge', 'effective_from', 'effective_to', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'customer_id' => 'string',
        'rate_per_kg' => 'decimal:2',
        'rate_per_km' => 'decimal:2',
        'fuel_surcharge_percent' => 'decimal:2',
        'min_charge' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?? now()->toDateString();
        return $query->where('effective_from', '<=', $date)
                     ->where(function ($q) use ($date) {
                         $q->whereNull('effective_to')
                           ->orWhere('effective_to', '>=', $date);
                     });
    }

    // Calculate price
    public function calculatePrice(float $weightKg, float $distanceKm): array
    {
        $byWeight = $this->rate_per_kg ? $weightKg * $this->rate_per_kg : null;
        $byDistance = $this->rate_per_km ? $distanceKm * $this->rate_per_km : null;

        $basePrice = $byWeight ?? $byDistance ?? 0;
        $fuelSurcharge = $basePrice * ($this->fuel_surcharge_percent / 100);
        $total = max($basePrice + $fuelSurcharge, $this->min_charge ?? 0);

        return [
            'base_price' => $basePrice,
            'fuel_surcharge' => $fuelSurcharge,
            'total' => $total,
        ];
    }
}

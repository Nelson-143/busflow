<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use CrudTrait;

    protected $fillable = [
        'key',
        'name',
        'description',
        'monthly_price',
        'annual_price',
        'user_limit',
        'vehicle_limit',
        'features',
        'is_active',
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'annual_price' => 'decimal:2',
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function setFeaturesAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $this->attributes['features'] = json_encode(json_last_error() === JSON_ERROR_NONE ? $decoded : []);
            return;
        }

        $this->attributes['features'] = json_encode($value ?? []);
    }
}

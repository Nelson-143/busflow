<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'customers';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'name', 'type', 'email', 'phone', 'address',
        'tax_id', 'credit_limit', 'outstanding_balance', 'payment_terms_days',
        'credit_rating', 'credit_hold_until', 'portal_access', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'credit_limit' => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
        'credit_hold_until' => 'date',
        'portal_access' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function shipmentOrders()
    {
        return $this->hasMany(ShipmentOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function rateCards()
    {
        return $this->hasMany(RateCard::class);
    }

    public function profile()
    {
        return $this->hasOne(CustomerProfile::class);
    }

    public function events()
    {
        return $this->hasMany(CustomerEvent::class);
    }

    // Accessors
    public function getCreditAvailableAttribute(): float
    {
        return $this->credit_limit - $this->outstanding_balance;
    }

    public function getIsCreditOnHoldAttribute(): bool
    {
        return $this->credit_hold_until && $this->credit_hold_until > now();
    }

    // Scopes
    public function scopeCorporate($query)
    {
        return $query->where('type', 'company');
    }

    public function scopeHasPortalAccess($query)
    {
        return $query->where('portal_access', true);
    }

    public function scopeCreditWorthy($query)
    {
        return $query->where('credit_limit', '>', 0)
                     ->where(function ($q) {
                         $q->whereNull('credit_hold_until')
                           ->orWhere('credit_hold_until', '<=', now());
                     });
    }
}

<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory,CrudTrait;

    protected $table = 'payments';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'invoice_id', 'subscription_plan_id', 'payment_type',
        'billing_cycle', 'period_starts_at', 'period_ends_at', 'amount', 'currency',
        'method', 'transaction_reference', 'provider_payload', 'admin_notes',
        'recorded_by', 'status', 'paid_at'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'invoice_id' => 'string',
        'subscription_plan_id' => 'integer',
        'amount' => 'decimal:2',
        'provider_payload' => 'array',
        'period_starts_at' => 'date',
        'period_ends_at' => 'date',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function setProviderPayloadAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $this->attributes['provider_payload'] = json_encode(json_last_error() === JSON_ERROR_NONE ? $decoded : null);
            return;
        }

        $this->attributes['provider_payload'] = json_encode($value);
    }

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(Admin::class, 'recorded_by');
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOperationalRevenue($query)
    {
        return $query
            ->whereNull('subscription_plan_id')
            ->where(function ($query) {
                $query->where('payment_type', 'invoice')
                    ->orWhereNull('payment_type');
            });
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

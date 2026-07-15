<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverAdvance extends Model
{
    use HasFactory;

    protected $table = 'driver_advances';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'driver_id', 'trip_id', 'amount', 'currency',
        'purpose', 'issued_by', 'issued_at', 'reconciled_amount',
        'balance_returned', 'reconciled_at', 'reconciled_by',
        'adjustment_reason', 'status'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'driver_id' => 'string',
        'trip_id' => 'string',
        'amount' => 'decimal:2',
        'reconciled_amount' => 'decimal:2',
        'balance_returned' => 'decimal:2',
        'issued_at' => 'datetime',
        'reconciled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function reconciledBy()
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    // Accessors
    public function getRemainingBalanceAttribute(): float
    {
        return $this->amount - $this->reconciled_amount;
    }

    public function getApprovedExpenseTotalAttribute(): float
    {
        return (float) Expense::where('tenant_id', $this->tenant_id)
            ->where('trip_id', $this->trip_id)
            ->where('driver_id', $this->driver_id)
            ->whereIn('status', ['approved', 'reimbursed'])
            ->sum('amount');
    }

    public function getReceiptBackedExpenseTotalAttribute(): float
    {
        return (float) Expense::where('tenant_id', $this->tenant_id)
            ->where('trip_id', $this->trip_id)
            ->where('driver_id', $this->driver_id)
            ->whereIn('status', ['approved', 'reimbursed'])
            ->where(function ($query) {
                $query->whereNotNull('receipt_photo_url')
                    ->orWhereNotNull('receipt_number');
            })
            ->sum('amount');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'issued' => 'warning',
            'partially_used' => 'info',
            'fully_reconciled' => 'success',
            'over_spent' => 'danger',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopeUnreconciled($query)
    {
        return $query->where('status', '!=', 'fully_reconciled');
    }

    public function scopeByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }
}

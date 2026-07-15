<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashDrawerReconciliation extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'clerk_id', 'business_date', 'starting_cash',
        'cash_collected', 'expected_cash', 'actual_cash', 'difference',
        'difference_reason', 'handover_notes', 'handover_to', 'completed_at',
    ];

    protected $casts = [
        'business_date' => 'date',
        'starting_cash' => 'decimal:2',
        'cash_collected' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'difference' => 'decimal:2',
        'completed_at' => 'datetime',
    ];
}

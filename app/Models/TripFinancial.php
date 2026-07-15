<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripFinancial extends Model
{
    use HasFactory;

    protected $table = 'trip_financials';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'trip_id', 'revenue_share_percent', 'revenue_split_method',
        'split_config', 'allocated_revenue', 'allocated_expenses',
        'allocated_profit', 'notes'
    ];

    protected $casts = [
        'id' => 'string',
        'trip_id' => 'string',
        'revenue_share_percent' => 'decimal:2',
        'split_config' => 'array',
        'allocated_revenue' => 'decimal:2',
        'allocated_expenses' => 'decimal:2',
        'allocated_profit' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    // Calculate profit margin
    public function getProfitMarginAttribute(): ?float
    {
        if (!$this->allocated_revenue || $this->allocated_revenue == 0) {
            return null;
        }
        return ($this->allocated_profit / $this->allocated_revenue) * 100;
    }
}

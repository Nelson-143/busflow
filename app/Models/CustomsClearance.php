<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomsClearance extends Model
{
    use HasFactory;

    protected $table = 'customs_clearances';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'clearance_number', 'border_name', 'border_post_id',
        'country_from', 'country_to', 'status', 'hs_code', 'declared_value',
        'duty_amount', 'vat_amount', 'excise_duty', 'other_taxes', 'total_taxes',
        'currency', 'customs_agent_id', 'transit_bond_number', 'transit_bond_url',
        'clearance_started_at', 'clearance_completed_at', 'reference_number',
        'notes', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'border_post_id' => 'string',
        'declared_value' => 'decimal:2',
        'duty_amount' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'excise_duty' => 'decimal:2',
        'other_taxes' => 'decimal:2',
        'total_taxes' => 'decimal:2',
        'clearance_started_at' => 'datetime',
        'clearance_completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function borderPost()
    {
        return $this->belongsTo(BorderPost::class);
    }

    public function customsAgent()
    {
        return $this->belongsTo(User::class, 'customs_agent_id');
    }

    public function trips()
    {
        return $this->belongsToMany(Trip::class, 'customs_clearance_trips');
    }

    public function shipments()
    {
        return $this->hasMany(CustomsShipment::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(CustomsStatusHistory::class);
    }

    // Accessors
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'docs_received' => 'info',
            'pre_lodged' => 'primary',
            'pending_assessment' => 'warning',
            'duty_paid' => 'success',
            'cleared' => 'success',
            'rejected' => 'danger',
            'on_hold' => 'danger',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereNotIn('status', ['cleared', 'rejected']);
    }

    public function scopeByBorder($query, $borderName)
    {
        return $query->where('border_name', $borderName);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopPurchaseOrder extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $with = ['creator', 'approver', 'receiver'];

    protected $fillable = [
        'id', 'tenant_id', 'po_number', 'workshop_request_id', 'workshop_supplier_id',
        'supplier_name', 'supplier_contact', 'supplier_address', 'operation_location', 'expected_delivery_date',
        'status', 'subtotal', 'tax_rate', 'tax_amount', 'total_amount', 'terms', 'notes',
        'approval_flow', 'approval_step', 'approval_history',
        'created_by', 'approved_by', 'approved_at', 'received_by', 'received_at',
    ];

    protected $casts = [
        'expected_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'received_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'approval_flow' => 'array',
        'approval_history' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(WorkshopPurchaseOrderItem::class);
    }

    public function workshopRequest()
    {
        return $this->belongsTo(WorkshopRequest::class);
    }

    public function supplier()
    {
        return $this->belongsTo(WorkshopSupplier::class, 'workshop_supplier_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'approved', 'sent' => 'blue',
            'partially_received' => 'warning',
            'received' => 'success',
            'cancelled' => 'secondary',
            default => 'orange',
        };
    }

    public function getCurrentApprovalStepLabelAttribute(): string
    {
        return \App\Support\ApprovalFlow::label(\App\Support\ApprovalFlow::currentStep($this));
    }

    public function getApprovalFlowLabelAttribute(): string
    {
        return collect($this->approval_flow ?: ['company_admin'])
            ->map(fn ($step) => \Illuminate\Support\Str::headline($step))
            ->implode(' -> ');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $table = 'expenses';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $with = ['tenant', 'createdBy', 'approvedBy'];

    protected $fillable = [
        'id', 'tenant_id', 'trip_id', 'driver_id', 'vehicle_id',
        'maintenance_log_id', 'workshop_request_id', 'category',
        'custom_category', 'amount', 'currency', 'description',
        'receipt_photo_url', 'receipt_number', 'supplier_name',
        'location_lat', 'location_lng', 'expense_date', 'status',
        'source_role', 'created_by', 'approved_by', 'approved_at',
        'fraud_flag', 'fraud_reason', 'approval_flow', 'approval_step',
        'approval_history', 'synced_at'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'trip_id' => 'string',
        'driver_id' => 'string',
        'vehicle_id' => 'string',
        'maintenance_log_id' => 'string',
        'workshop_request_id' => 'string',
        'amount' => 'decimal:2',
        'location_lat' => 'decimal:8',
        'location_lng' => 'decimal:8',
        'expense_date' => 'date',
        'approved_at' => 'datetime',
        'fraud_flag' => 'boolean',
        'approval_flow' => 'array',
        'approval_history' => 'array',
        'synced_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function workshopRequest()
    {
        return $this->belongsTo(WorkshopRequest::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getReceiptRequiredAttribute(): bool
    {
        return (bool) ($this->expense_policy['receipt_required'] ?? in_array($this->category, ['fuel', 'toll', 'ferry', 'repair'], true));
    }

    public function getExpensePolicyAttribute(): array
    {
        $policy = $this->tenant?->settings['expense_policy'] ?? [];
        $customPolicy = collect($this->tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(function ($category) {
                $key = $category['key'] ?? null;

                return $key ? [$key => $category] : [];
            })
            ->all();
        $categoryKey = $this->category === 'other' && $this->custom_category
            ? str($this->custom_category)->slug('_')->toString()
            : $this->category;

        return array_merge(static::defaultExpensePolicy()[$categoryKey] ?? $customPolicy[$categoryKey] ?? [
            'label' => $this->custom_category ?: ucwords(str_replace('_', ' ', (string) $this->category)),
            'method' => 'cash',
            'approval' => 'dispatcher',
            'receipt_required' => false,
            'partner_stations' => [],
        ], $policy[$categoryKey] ?? []);
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->custom_category ?: ucwords(str_replace('_', ' ', (string) $this->category));
    }

    public function getExpenseMethodLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->expense_policy['method'] ?? 'cash'));
    }

    public function getApprovalWorkflowLabelAttribute(): string
    {
        $flow = $this->approval_flow ?: [$this->expense_policy['approval'] ?? 'dispatcher'];

        return collect($flow)->map(fn ($step) => \Illuminate\Support\Str::headline($step))->implode(' -> ');
    }

    public function getCurrentApprovalStepLabelAttribute(): string
    {
        return \App\Support\ApprovalFlow::label(\App\Support\ApprovalFlow::currentStep($this));
    }

    public function getHasReceiptAttribute(): bool
    {
        return filled($this->receipt_photo_url) || filled($this->receipt_number);
    }

    public function getDuplicateReceiptCountAttribute(): int
    {
        if (! filled($this->receipt_number)) {
            return 0;
        }

        return static::where('tenant_id', $this->tenant_id)
            ->where('receipt_number', $this->receipt_number)
            ->where('id', '!=', $this->id)
            ->count();
    }

    public function getTripAdvanceAttribute(): ?DriverAdvance
    {
        if (! $this->trip_id || ! $this->driver_id) {
            return null;
        }

        return DriverAdvance::where('tenant_id', $this->tenant_id)
            ->where('trip_id', $this->trip_id)
            ->where('driver_id', $this->driver_id)
            ->latest('issued_at')
            ->first();
    }

    public function getTripApprovedExpenseTotalAttribute(): float
    {
        if (! $this->trip_id || ! $this->driver_id) {
            return 0;
        }

        return (float) static::where('tenant_id', $this->tenant_id)
            ->where('trip_id', $this->trip_id)
            ->where('driver_id', $this->driver_id)
            ->whereIn('status', ['approved', 'reimbursed'])
            ->sum('amount');
    }

    public function getReceiptReconciliationNotesAttribute(): array
    {
        $notes = [];

        if ($this->receipt_required && ! $this->has_receipt) {
            $notes[] = 'Receipt required for '.str_replace('_', ' ', $this->category).'.';
        }

        if ($this->duplicate_receipt_count > 0) {
            $notes[] = 'Receipt number already appears on '.$this->duplicate_receipt_count.' other expense(s).';
        }

        if ($this->trip_advance && ((float) $this->trip_approved_expense_total + (float) $this->amount) > (float) $this->trip_advance->amount) {
            $notes[] = 'This may exceed the trip advance.';
        }

        if (! filled($this->receipt_number) && filled($this->receipt_photo_url)) {
            $notes[] = 'Receipt photo uploaded, but receipt number is missing.';
        }

        return $notes;
    }

    public function getReceiptReconciliationStatusAttribute(): string
    {
        if ($this->status === 'rejected') {
            return 'rejected';
        }

        if ($this->fraud_flag || $this->duplicate_receipt_count > 0) {
            return 'review';
        }

        if ($this->receipt_required && ! $this->has_receipt) {
            return 'missing';
        }

        if ($this->status === 'approved' || $this->status === 'reimbursed') {
            return 'matched';
        }

        return $this->has_receipt ? 'ready' : 'optional';
    }

    public function getReceiptReconciliationBadgeAttribute(): string
    {
        return match ($this->receipt_reconciliation_status) {
            'matched' => 'success',
            'ready' => 'blue',
            'optional' => 'secondary',
            'missing' => 'warning',
            'review' => 'danger',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    // Accessors
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'reimbursed' => 'info',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFraudulent($query)
    {
        return $query->where('fraud_flag', true);
    }

    public function scopeByTrip($query, $tripId)
    {
        return $query->where('trip_id', $tripId);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public static function defaultExpensePolicy(): array
    {
        return [
            'fuel' => ['label' => 'Fuel', 'method' => 'advance', 'approval' => 'dispatcher', 'receipt_required' => true, 'partner_stations' => []],
            'food' => ['label' => 'Food', 'method' => 'advance', 'approval' => 'dispatcher', 'receipt_required' => false, 'partner_stations' => []],
            'toll' => ['label' => 'Toll / ferry', 'method' => 'cash', 'approval' => 'dispatcher', 'receipt_required' => true, 'partner_stations' => []],
            'parking' => ['label' => 'Parking', 'method' => 'cash', 'approval' => 'dispatcher', 'receipt_required' => false, 'partner_stations' => []],
            'repair' => ['label' => 'Emergency repair', 'method' => 'cash', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'tyres' => ['label' => 'Tyres', 'method' => 'purchase_order', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'insurance' => ['label' => 'Insurance', 'method' => 'company_account', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'road_license' => ['label' => 'Road license', 'method' => 'company_account', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'permits' => ['label' => 'Permits', 'method' => 'company_account', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'partner_fuel_invoice' => ['label' => 'Partner fuel invoice', 'method' => 'partner_station', 'approval' => 'owner', 'receipt_required' => true, 'partner_stations' => []],
            'other' => ['label' => 'Other expense', 'method' => 'cash', 'approval' => 'dispatcher', 'receipt_required' => false, 'partner_stations' => []],
        ];
    }
}

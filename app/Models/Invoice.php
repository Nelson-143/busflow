<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'invoice_number', 'shipment_order_id', 'customer_id',
        'issue_date', 'due_date', 'subtotal', 'tax_amount', 'total_amount',
        'currency', 'status', 'payment_method', 'paid_at', 'pdf_url',
        'sent_at', 'reminder_sent_at', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'shipment_order_id' => 'string',
        'customer_id' => 'string',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'sent_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function shipmentOrder()
    {
        return $this->belongsTo(ShipmentOrder::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessors
    public function getBalanceDueAttribute(): float
    {
        $paid = $this->payments->where('status', 'completed')->sum('amount');
        return $this->total_amount - $paid;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'paid' && $this->due_date < now()->toDateString();
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->is_overdue && $this->status !== 'paid') {
            return 'danger';
        }

        return match($this->status) {
            'draft' => 'secondary',
            'sent' => 'info',
            'viewed' => 'primary',
            'paid' => 'success',
            'overdue' => 'danger',
            'cancelled' => 'secondary',
            'written_off' => 'warning',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopeUnpaid($query)
    {
        return $query->where('status', '!=', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                     ->where('status', '!=', 'paid');
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }
}

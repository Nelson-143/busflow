<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShipmentOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $with = ['customer'];

    protected $table = 'shipment_orders';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'order_number', 'customer_id', 'origin_location',
        'origin_lat', 'origin_lng', 'destination_location', 'destination_lat',
        'destination_lng', 'cargo_type', 'cargo_description', 'measurement_quantity',
        'measurement_unit', 'weight_kg', 'volume_cbm', 'container_type', 'requested_pickup_date',
        'requested_delivery_date', 'quoted_amount', 'final_amount',
        'quote_status', 'quote_sent_at', 'quote_accepted_at', 'quote_rejected_at',
        'quote_expires_at', 'quote_notes', 'quote_breakdown', 'currency', 'payment_status',
        'priority', 'notes', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'customer_id' => 'string',
        'origin_lat' => 'decimal:8',
        'origin_lng' => 'decimal:8',
        'destination_lat' => 'decimal:8',
        'destination_lng' => 'decimal:8',
        'measurement_quantity' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'volume_cbm' => 'decimal:2',
        'quoted_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'quote_breakdown' => 'array',
        'quote_sent_at' => 'datetime',
        'quote_accepted_at' => 'datetime',
        'quote_rejected_at' => 'datetime',
        'quote_expires_at' => 'datetime',
        'requested_pickup_date' => 'date',
        'requested_delivery_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function consignments()
    {
        return $this->hasMany(Consignment::class);
    }

    public function consignment()
    {
        return $this->hasOne(Consignment::class);
    }

    public function manifests()
    {
        return $this->belongsToMany(ParcelManifest::class, 'manifest_shipment_orders')->withTimestamps();
    }

    public function statusHistory()
    {
        return $this->hasMany(ShipmentOrderStatusHistory::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'entity');
    }

    public function customsShipments()
    {
        return $this->hasMany(CustomsShipment::class);
    }

    // Derived status (from trips)
    public function getDerivedStatusAttribute(): string
    {
        if ($this->trips->isEmpty()) {
            return 'draft';
        }

        $hasInTransit = $this->trips->contains(function ($trip) {
            return in_array($trip->status, ['in_transit', 'at_border', 'cleared']);
        });

        $hasDelivered = $this->trips->contains(function ($trip) {
            return $trip->status === 'delivered';
        });

        $allCancelled = $this->trips->every(function ($trip) {
            return $trip->status === 'cancelled';
        });

        if ($allCancelled) {
            return 'cancelled';
        }

        if ($hasDelivered) {
            return 'delivered';
        }

        if ($hasInTransit) {
            return 'in_transit';
        }

        return 'assigned';
    }

    // Scopes
    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->whereHas('trips', function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    public function scopePendingPayment($query)
    {
        return $query->where('payment_status', '!=', 'paid');
    }

    public function getMeasurementLabelAttribute(): string
    {
        $quantity = $this->measurement_quantity ?? $this->weight_kg;
        $unit = $this->measurement_unit ?: 'kg';

        if ($quantity === null) {
            return 'Not set';
        }

        return number_format((float) $quantity, 2).' '.$unit;
    }

    public function getQuoteChargeLinesAttribute(): array
    {
        return collect($this->quote_breakdown['charges'] ?? [])
            ->filter(fn ($charge) => filled($charge['label'] ?? null))
            ->map(fn ($charge) => [
                'label' => $charge['label'],
                'amount' => (float) ($charge['amount'] ?? 0),
            ])
            ->values()
            ->all();
    }
}

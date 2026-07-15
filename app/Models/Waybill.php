<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Waybill extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'customer_id', 'trip_id', 'tracking_number', 'barcode',
        'collection_otp', 'collection_otp_expires_at', 'collection_otp_verified_at',
        'service_type', 'shipper_name', 'shipper_phone', 'shipper_email',
        'origin_location', 'consignee_name', 'consignee_phone',
        'destination_location', 'package_name', 'package_description', 'weight_kg', 'pieces',
        'length_cm', 'width_cm', 'height_cm', 'declared_value', 'is_fragile',
        'amount', 'currency', 'payment_method',
        'payment_reference', 'payment_status', 'status', 'received_at',
        'manifested_at', 'dispatched_at', 'in_transit_at', 'arrived_at',
        'out_for_delivery_at', 'delivered_at', 'unclaimed_at',
        'return_initiated_at', 'returned_at', 'abandoned_at',
        'pickup_deadline_at', 'storage_fee_waived', 'created_by', 'notes',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'length_cm' => 'decimal:2',
        'width_cm' => 'decimal:2',
        'height_cm' => 'decimal:2',
        'declared_value' => 'decimal:2',
        'is_fragile' => 'boolean',
        'amount' => 'decimal:2',
        'collection_otp_expires_at' => 'datetime',
        'collection_otp_verified_at' => 'datetime',
        'received_at' => 'datetime',
        'manifested_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'in_transit_at' => 'datetime',
        'arrived_at' => 'datetime',
        'out_for_delivery_at' => 'datetime',
        'delivered_at' => 'datetime',
        'unclaimed_at' => 'datetime',
        'return_initiated_at' => 'datetime',
        'returned_at' => 'datetime',
        'abandoned_at' => 'datetime',
        'pickup_deadline_at' => 'datetime',
        'storage_fee_waived' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function consignment()
    {
        return $this->hasOne(Consignment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function manifests()
    {
        return $this->belongsToMany(ParcelManifest::class, 'manifest_waybills')->withTimestamps();
    }

    public function statusHistory()
    {
        return $this->hasMany(WaybillStatusHistory::class)->latest();
    }

    public function unclaimedLogs()
    {
        return $this->hasMany(UnclaimedPackageLog::class)->latest('action_at');
    }

    public function storageFeeTransactions()
    {
        return $this->hasMany(StorageFeeTransaction::class)->latest();
    }

    public function proofOfDelivery()
    {
        return $this->hasOne(ProofOfDelivery::class, 'entity_id')->where('entity_type', 'waybill');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'received' => 'info',
            'manifested' => 'warning',
            'dispatched', 'in_transit' => 'primary',
            'arrived', 'out_for_delivery' => 'secondary',
            'unclaimed', 'reminded', 'escalated' => 'warning',
            'return_initiated', 'returned' => 'orange',
            'delivered' => 'success',
            'abandoned' => 'danger',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public function getCanEditAtFrontDeskAttribute(): bool
    {
        return in_array($this->status, ['received', 'manifested'], true);
    }

    public function getUnclaimedAgeDaysAttribute(): int
    {
        $start = $this->arrived_at ?: $this->created_at;

        return $start ? max(0, (int) $start->diffInDays(now())) : 0;
    }

    public function getPendingStorageFeesAttribute(): float
    {
        return (float) $this->storageFeeTransactions()
            ->where('status', 'pending')
            ->sum('amount');
    }
}

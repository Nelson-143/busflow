<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TripStop extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'trip_id',
        'stop_order',
        'location',
        'lat',
        'lng',
        'stop_type',
        'status',
        'planned_arrival_at',
        'actual_arrival_at',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'tenant_id' => 'string',
        'trip_id' => 'string',
        'stop_order' => 'integer',
        'lat' => 'decimal:8',
        'lng' => 'decimal:8',
        'planned_arrival_at' => 'datetime',
        'actual_arrival_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function pickupConsignments()
    {
        return $this->hasMany(Consignment::class, 'pickup_stop_id');
    }

    public function dropoffConsignments()
    {
        return $this->hasMany(Consignment::class, 'dropoff_stop_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'success',
            'arrived' => 'warning',
            'skipped' => 'secondary',
            default => 'blue',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->stop_type));
    }
}

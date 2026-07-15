<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripHandoff extends Model
{
    use HasFactory;

    protected $table = 'trip_handoffs';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'from_trip_id', 'to_trip_id', 'handoff_location',
        'handoff_lat', 'handoff_lng', 'cargo_condition', 'seal_number_in',
        'seal_number_out', 'photos', 'signed_by_from_driver', 'signed_by_to_driver',
        'signed_by_witness', 'witness_name', 'witness_phone', 'completed_at'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'from_trip_id' => 'string',
        'to_trip_id' => 'string',
        'handoff_lat' => 'decimal:8',
        'handoff_lng' => 'decimal:8',
        'photos' => 'array',
        'signed_by_from_driver' => 'boolean',
        'signed_by_to_driver' => 'boolean',
        'signed_by_witness' => 'boolean',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function fromTrip()
    {
        return $this->belongsTo(Trip::class, 'from_trip_id');
    }

    public function toTrip()
    {
        return $this->belongsTo(Trip::class, 'to_trip_id');
    }
}

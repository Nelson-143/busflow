<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProofOfDelivery extends Model
{
    use HasFactory;

    protected $table = 'proof_of_deliveries';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'trip_id', 'entity_type', 'entity_id', 'delivery_type',
        'delivery_photo_url', 'seal_photo_url', 'cargo_photo_url', 'signer_photo_url',
        'signature_svg', 'signed_by_name', 'signed_by_phone', 'signed_by_id_type',
        'signed_by_id_number', 'id_verified_by', 'id_verification_method',
        'gps_lat', 'gps_lng', 'gps_accuracy', 'delivery_location_name',
        'cargo_condition', 'damage_description', 'damage_photos', 'delivered_at',
        'synced_at', 'captured_by', 'verified_by',
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'trip_id' => 'string',
        'entity_id' => 'string',
        'gps_lat' => 'decimal:8',
        'gps_lng' => 'decimal:8',
        'gps_accuracy' => 'decimal:2',
        'damage_photos' => 'array',
        'delivered_at' => 'datetime',
        'synced_at' => 'datetime',
        'captured_by' => 'string',
        'verified_by' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function waybill()
    {
        return $this->belongsTo(Waybill::class, 'entity_id')->where('entity_type', 'waybill');
    }

    public function capturer()
    {
        return $this->belongsTo(User::class, 'captured_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

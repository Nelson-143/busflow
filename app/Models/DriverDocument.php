<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverDocument extends Model
{
    use HasFactory;

    protected $table = 'driver_documents';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'driver_id', 'type', 'file_url', 'expiry_date',
        'is_verified', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'id' => 'string',
        'driver_id' => 'string',
        'expiry_date' => 'date',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // Scopes
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }
}

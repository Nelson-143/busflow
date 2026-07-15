<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VehicleDocument extends Model
{
    use HasFactory;

    protected $table = 'vehicle_documents';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'vehicle_id', 'type', 'document_name', 'file_url', 'issue_date',
        'expiry_date', 'reminder_days_before_expiry', 'is_notified', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'vehicle_id' => 'string',
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'reminder_days_before_expiry' => 'integer',
        'is_notified' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->document_name ?: ucwords(str_replace('_', ' ', $this->type));
    }

    // Scopes
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('expiry_date', '<=', now()->addDays($days))
                     ->where('expiry_date', '>', now());
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleAssetEvent extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'vehicle_asset_id', 'maintenance_log_id',
        'event_type', 'odometer_km', 'measured_health_percent', 'reason',
        'notes', 'created_by',
    ];

    protected $casts = [
        'odometer_km' => 'decimal:2',
        'measured_health_percent' => 'decimal:2',
    ];

    public function asset()
    {
        return $this->belongsTo(VehicleAsset::class, 'vehicle_asset_id');
    }

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceInspection extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'maintenance_log_id', 'inspector_id',
        'odometer_km', 'checklist', 'remarks', 'submitted_at',
    ];

    protected $casts = [
        'checklist' => 'array',
        'odometer_km' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}

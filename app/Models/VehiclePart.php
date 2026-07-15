<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehiclePart extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'spare_part_id', 'vehicle_id', 'maintenance_log_id',
        'workshop_request_id', 'spare_part_movement_id', 'quantity', 'installation_date',
        'installation_odometer', 'installed_by', 'removal_date',
        'removal_odometer', 'removal_reason', 'removed_by', 'cost_allocated', 'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'installation_date' => 'date',
        'installation_odometer' => 'decimal:2',
        'removal_date' => 'date',
        'removal_odometer' => 'decimal:2',
        'cost_allocated' => 'decimal:2',
    ];

    public function part()
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }

    public function sparePart()
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function workshopRequest()
    {
        return $this->belongsTo(WorkshopRequest::class);
    }
}

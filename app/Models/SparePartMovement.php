<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartMovement extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'spare_part_id', 'vehicle_id', 'trip_id',
        'maintenance_log_id', 'workshop_request_id', 'workshop_request_item_id', 'operation_location', 'movement_type',
        'quantity', 'unit_cost', 'total_cost', 'reference_number',
        'duplicate_override_reason', 'performed_by', 'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function part()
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

    public function workshopRequestItem()
    {
        return $this->belongsTo(WorkshopRequestItem::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}

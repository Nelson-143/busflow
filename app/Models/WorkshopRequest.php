<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopRequest extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'request_number', 'vehicle_id', 'source_type',
        'source_id', 'operation_location', 'urgency', 'status', 'description', 'requested_by',
        'approved_by', 'approved_at', 'approval_notes', 'purchased_by',
        'purchased_at', 'installed_by', 'installed_at', 'installation_odometer',
        'total_parts_cost', 'total_labor_cost', 'total_cost', 'notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'purchased_at' => 'datetime',
        'installed_at' => 'datetime',
        'installation_odometer' => 'decimal:2',
        'total_parts_cost' => 'decimal:2',
        'total_labor_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function items()
    {
        return $this->hasMany(WorkshopRequestItem::class);
    }

    public function movements()
    {
        return $this->hasMany(SparePartMovement::class);
    }

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class, 'source_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(WorkshopPurchaseOrder::class);
    }
}

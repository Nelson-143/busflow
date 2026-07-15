<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'job_card_number', 'tenant_id', 'vehicle_id', 'mechanic_id',
        'driver_name', 'mechanic_name', 'foreman_name', 'manager_name',
        'service_type', 'checklist_template_key', 'operation_location',
        'priority', 'status', 'scheduled_at', 'expected_finish_at', 'started_at', 'completed_at',
        'odometer_at_service', 'estimated_cost', 'labor_cost', 'parts_cost',
        'total_cost', 'parts_replaced', 'work_requested', 'work_performed',
        'notes', 'approvals', 'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'expected_finish_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'odometer_at_service' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'parts_replaced' => 'array',
        'approvals' => 'array',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function assetEvents()
    {
        return $this->hasMany(VehicleAssetEvent::class);
    }

    public function workshopRequests()
    {
        return $this->hasMany(WorkshopRequest::class, 'source_id')
            ->where('source_type', 'maintenance_schedule');
    }

    public function partMovements()
    {
        return $this->hasMany(SparePartMovement::class);
    }

    public function installedParts()
    {
        return $this->hasMany(VehiclePart::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function inspections()
    {
        return $this->hasMany(MaintenanceInspection::class);
    }

    public function latestInspection()
    {
        return $this->hasOne(MaintenanceInspection::class)->latestOfMany();
    }

    public function defects()
    {
        return $this->hasMany(MaintenanceDefect::class);
    }

    public function labourLogs()
    {
        return $this->hasMany(MaintenanceLabourLog::class);
    }

    public function hasRelatedWork(): bool
    {
        if (! $this->exists) {
            return false;
        }

        foreach (['workshop_requests_count', 'part_movements_count', 'asset_events_count', 'expenses_count', 'inspections_count', 'defects_count', 'labour_logs_count'] as $countAttribute) {
            if (array_key_exists($countAttribute, $this->attributes) && (int) $this->attributes[$countAttribute] > 0) {
                return true;
            }
        }

        if ($this->relationLoaded('workshopRequests') && $this->workshopRequests->isNotEmpty()) {
            return true;
        }

        if ($this->relationLoaded('partMovements') && $this->partMovements->isNotEmpty()) {
            return true;
        }

        if ($this->relationLoaded('assetEvents') && $this->assetEvents->isNotEmpty()) {
            return true;
        }

        if ($this->relationLoaded('expenses') && $this->expenses->isNotEmpty()) {
            return true;
        }

        return $this->workshopRequests()->exists()
            || $this->partMovements()->exists()
            || $this->assetEvents()->exists()
            || $this->expenses()->exists()
            || $this->inspections()->exists()
            || $this->defects()->exists()
            || $this->labourLogs()->exists();
    }

    public function canBeDeleted(): bool
    {
        return $this->status === 'scheduled' && ! $this->hasRelatedWork();
    }

    public function canBeCancelled(): bool
    {
        return ! in_array($this->status, ['completed', 'cancelled'], true);
    }
}

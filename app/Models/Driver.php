<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'drivers';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'user_id', 'employee_number', 'name', 'phone',
        'email', 'date_of_birth', 'national_id', 'home_address', 'license_number',
        'license_class', 'license_expiry', 'license_issuing_country',
        'license_file_url', 'passport_photo_url', 'hire_date', 'employment_type',
        'daily_rate', 'monthly_salary', 'payment_method', 'bank_name', 'account_number',
        'emergency_contact_name', 'emergency_contact_relationship', 'emergency_contact_phone',
        'rating', 'status', 'availability_status', 'pwa_status', 'suspended_until',
        'status_reason', 'terminated_at',
        'home_lat', 'home_lng', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'user_id' => 'string',
        'rating' => 'decimal:2',
        'home_lat' => 'decimal:8',
        'home_lng' => 'decimal:8',
        'license_expiry' => 'date',
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'daily_rate' => 'decimal:2',
        'monthly_salary' => 'decimal:2',
        'suspended_until' => 'datetime',
        'terminated_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documents()
    {
        return $this->hasMany(DriverDocument::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function crewMember()
    {
        return $this->hasOne(CrewMember::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function advances()
    {
        return $this->hasMany(DriverAdvance::class);
    }

    public function vehicleAssignments()
    {
        return $this->hasMany(DriverVehicleAssignment::class);
    }

    public function currentVehicle()
    {
        return $this->hasOne(DriverVehicleAssignment::class)
            ->whereNull('unassigned_at')
            ->with(['vehicle', 'trip']);
    }

    public function statusEvents()
    {
        return $this->hasMany(DriverStatusEvent::class);
    }

    public function preTripInspections()
    {
        return $this->hasMany(DriverPreTripInspection::class);
    }

    public function sosAlerts()
    {
        return $this->hasMany(DriverSosAlert::class);
    }

    public function getIsReadyForAssignmentAttribute(): bool
    {
        return $this->status === 'active'
            && $this->availability_status === 'available'
            && $this->license_expiry->isFuture();
    }

    public function getReadinessReasonAttribute(): string
    {
        if ($this->status !== 'active') {
            return 'Driver status is '.str_replace('_', ' ', $this->status).'.';
        }
        if ($this->license_expiry->isPast()) {
            return 'Driver license has expired.';
        }
        if ($this->availability_status !== 'available') {
            return 'Driver is '.str_replace('_', ' ', $this->availability_status).'.';
        }

        return 'Ready for assignment.';
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'suspended' => 'danger',
            'on_leave' => 'warning',
            'terminated' => 'secondary',
            default => 'info',
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLicenseValid($query)
    {
        return $query->where('license_expiry', '>', now());
    }

    public function scopeTopRated($query, $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMemberProfile extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'user_id', 'employee_number', 'hire_date',
        'work_location', 'warehouse_id', 'workstation', 'monthly_salary_reference',
        'approval_limit', 'permissions', 'role_settings', 'shift_schedule',
        'training_completed', 'notes', 'suspended_until', 'suspension_reason',
        'created_by',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'monthly_salary_reference' => 'decimal:2',
        'approval_limit' => 'decimal:2',
        'permissions' => 'array',
        'role_settings' => 'array',
        'shift_schedule' => 'array',
        'training_completed' => 'array',
        'suspended_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}

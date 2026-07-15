<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrewMember extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'user_id', 'driver_id', 'home_branch_id', 'employee_number', 'name', 'phone', 'primary_role', 'qualified_roles', 'status', 'hire_date', 'certifications', 'notes', 'created_by'];
    protected $casts = ['qualified_roles' => 'array', 'hire_date' => 'date', 'certifications' => 'array'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function driver() { return $this->belongsTo(Driver::class); }
    public function homeBranch() { return $this->belongsTo(Branch::class, 'home_branch_id'); }
    public function departureAssignments() { return $this->hasMany(DepartureCrewAssignment::class); }
    public function departures() { return $this->belongsToMany(Departure::class, 'departure_crew_assignments')->withPivot(['role', 'status', 'reported_at', 'released_at'])->withTimestamps(); }
}

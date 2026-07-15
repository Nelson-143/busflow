<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DepartureCrewAssignment extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'departure_id', 'crew_member_id', 'role', 'status', 'reported_at', 'released_at', 'allowance_amount', 'allowance_currency', 'assigned_by', 'notes'];
    protected $casts = ['reported_at' => 'datetime', 'released_at' => 'datetime', 'allowance_amount' => 'decimal:2'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function departure() { return $this->belongsTo(Departure::class); }
    public function crewMember() { return $this->belongsTo(CrewMember::class); }
    public function assigner() { return $this->belongsTo(User::class, 'assigned_by'); }
}

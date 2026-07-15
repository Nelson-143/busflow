<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'code', 'name', 'phone', 'email', 'address', 'city', 'country', 'latitude', 'longitude', 'operating_hours', 'settings', 'is_active', 'created_by'];
    protected $casts = ['latitude' => 'decimal:8', 'longitude' => 'decimal:8', 'operating_hours' => 'array', 'settings' => 'array', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function routeStops() { return $this->hasMany(RouteStop::class); }
    public function crewMembers() { return $this->hasMany(CrewMember::class, 'home_branch_id'); }
}

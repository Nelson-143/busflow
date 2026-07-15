<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailBehavior;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, MustVerifyEmailBehavior, SoftDeletes, Notifiable;

    protected $table = 'users';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'name', 'email', 'phone', 'password', 'password_hash',
        'role', 'avatar_url', 'is_active', 'last_login_at',
        'email_verified_at', 'phone_verified_at', 'created_by'
    ];

    protected $hidden = [
        'password',
        'password_hash',
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    public function createdTrips()
    {
        return $this->hasMany(Trip::class, 'created_by');
    }

    public function dispatchedTrips()
    {
        return $this->hasMany(Trip::class, 'dispatcher_id');
    }

    public function approvedExpenses()
    {
        return $this->hasMany(Expense::class, 'approved_by');
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    public function teamProfile()
    {
        return $this->hasOne(TeamMemberProfile::class);
    }

    public function teamEvents()
    {
        return $this->hasMany(TeamMemberEvent::class);
    }

    // Accessors
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function setPasswordAttribute($value): void
    {
        if ($value) {
            $this->attributes['password_hash'] = $value;
        }
    }

    // Check if user has permission
    public function hasPermission(string $permission): bool
    {
        $this->loadMissing('teamProfile', 'roles');

        $profilePermissions = $this->teamProfile?->permissions ?? [];

        if (is_string($profilePermissions)) {
            $profilePermissions = json_decode($profilePermissions, true) ?: [];
        }

        if (in_array($permission, $profilePermissions ?? [], true)) {
            return true;
        }

        foreach ($this->roles->where('tenant_id', $this->tenant_id) as $role) {
            if (in_array($permission, $role->permissions ?? [])) {
                return true;
            }
        }

        return false;
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }
}

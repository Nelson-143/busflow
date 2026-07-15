<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\SubscriptionLifecycle;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Tenant extends Model
{
    use HasFactory, SoftDeletes,CrudTrait;

    protected $table = 'tenants';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'name', 'slug', 'email', 'phone', 'logo_url', 'address', 'country',
        'tax_id', 'subscription_plan', 'subscription_status', 'billing_cycle',
        'grace_days', 'trial_ends_at', 'grace_ends_at', 'subscription_expires_at',
        'suspended_at', 'custom_plan_name', 'custom_monthly_price', 'custom_annual_price',
        'custom_plan_features', 'is_active', 'settings', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'settings' => 'array',
        'custom_plan_features' => 'array',
        'trial_ends_at' => 'datetime',
        'grace_ends_at' => 'datetime',
        'subscription_expires_at' => 'datetime',
        'suspended_at' => 'datetime',
        'custom_monthly_price' => 'decimal:2',
        'custom_annual_price' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function transportRoutes()
    {
        return $this->hasMany(TransportRoute::class);
    }

    public function busSchedules()
    {
        return $this->hasMany(BusSchedule::class);
    }

    public function departures()
    {
        return $this->hasMany(Departure::class);
    }

    public function seatLayouts()
    {
        return $this->hasMany(SeatLayout::class);
    }

    public function crewMembers()
    {
        return $this->hasMany(CrewMember::class);
    }

    public function operatorStorefront()
    {
        return $this->hasOne(OperatorStorefront::class);
    }

    public function ticketTemplate()
    {
        return $this->hasOne(TicketTemplate::class);
    }

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function shipmentOrders()
    {
        return $this->hasMany(ShipmentOrder::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function subscriptionPayments()
    {
        return $this->hasMany(Payment::class)
            ->where(fn ($query) => $query->where('payment_type', 'subscription')->orWhereNotNull('subscription_plan_id'));
    }

    public function geofences()
    {
        return $this->hasMany(Geofence::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSubscribed($query)
    {
        return $query->whereIn('subscription_status', ['trialing', 'active']);
    }

    public function getSubscriptionStatusLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->subscription_status ?: 'trialing'));
    }

    public function getSubscriptionBlocksOperationsAttribute(): bool
    {
        return $this->subscription_status === 'suspended';
    }

    public function setSettingsAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $this->attributes['settings'] = json_encode(json_last_error() === JSON_ERROR_NONE ? $decoded : []);
            return;
        }

        $this->attributes['settings'] = json_encode($value ?? []);
    }

    public function setCustomPlanFeaturesAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $this->attributes['custom_plan_features'] = json_encode(json_last_error() === JSON_ERROR_NONE ? $decoded : []);
            return;
        }

        $this->attributes['custom_plan_features'] = json_encode($value ?? []);
    }

    protected static function booted(): void
    {
        static::creating(function (Tenant $tenant) {
            $tenant->id = $tenant->id ?: (string) Str::uuid();
            $tenant->slug = $tenant->slug ?: Str::slug($tenant->name);
            $tenant->subscription_plan = $tenant->subscription_plan ?: 'flow_start';
            $tenant->subscription_status = $tenant->subscription_status ?: 'trialing';
            $tenant->billing_cycle = $tenant->billing_cycle ?: 'monthly';
            $tenant->grace_days = $tenant->grace_days ?: SubscriptionLifecycle::DEFAULT_GRACE_DAYS;
            $tenant->trial_ends_at = $tenant->trial_ends_at ?: now()->addDays(SubscriptionLifecycle::TRIAL_DAYS);
        });

        static::created(function (Tenant $tenant) {
            if (! $tenant->email) {
                return;
            }

            $owner = User::firstOrCreate(
                ['tenant_id' => $tenant->id, 'email' => $tenant->email],
                [
                    'id' => (string) Str::uuid(),
                    'name' => $tenant->name.' Admin',
                    'phone' => $tenant->phone,
                    'password_hash' => Hash::make(Str::random(32)),
                    'role' => 'company_admin',
                    'is_active' => false,
                    'created_by' => $tenant->created_by,
                ]
            );

            try {
                app(\App\Services\UserInvitationService::class)->send($owner);
            } catch (\Throwable $exception) {
                Log::warning('Tenant admin invitation email could not be sent.', [
                    'tenant_id' => $tenant->id,
                    'user_id' => $owner->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Trip extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'trips';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'shipment_order_id', 'trip_number', 'trip_sequence',
        'trip_type', 'load_type', 'parent_trip_id', 'handoff_from_trip_id', 'handoff_to_trip_id',
        'handoff_notes', 'handoff_photo_url', 'vehicle_id', 'driver_id',
        'dispatcher_id', 'origin_location', 'origin_lat', 'origin_lng',
        'destination_location', 'destination_lat', 'destination_lng',
        'planned_departure', 'actual_departure', 'planned_arrival', 'actual_arrival',
        'starting_odometer', 'ending_odometer', 'route_distance_km',
        'actual_distance_km', 'fuel_consumed_liters', 'status',
        'current_location_lat', 'current_location_lng', 'last_gps_update_at', 'created_by'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'shipment_order_id' => 'string',
        'parent_trip_id' => 'string',
        'handoff_from_trip_id' => 'string',
        'handoff_to_trip_id' => 'string',
        'vehicle_id' => 'string',
        'driver_id' => 'string',
        'dispatcher_id' => 'string',
        'origin_lat' => 'decimal:8',
        'origin_lng' => 'decimal:8',
        'destination_lat' => 'decimal:8',
        'destination_lng' => 'decimal:8',
        'starting_odometer' => 'decimal:2',
        'ending_odometer' => 'decimal:2',
        'route_distance_km' => 'decimal:2',
        'actual_distance_km' => 'decimal:2',
        'fuel_consumed_liters' => 'decimal:2',
        'current_location_lat' => 'decimal:8',
        'current_location_lng' => 'decimal:8',
        'planned_departure' => 'datetime',
        'actual_departure' => 'datetime',
        'planned_arrival' => 'datetime',
        'actual_arrival' => 'datetime',
        'last_gps_update_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function shipmentOrder()
    {
        return $this->belongsTo(ShipmentOrder::class);
    }

    public function manifests()
    {
        return $this->hasMany(ParcelManifest::class);
    }

    public function waybills()
    {
        return $this->hasMany(Waybill::class);
    }

    public function consignments()
    {
        return $this->hasMany(Consignment::class);
    }

    public function stops()
    {
        return $this->hasMany(TripStop::class)->orderBy('stop_order');
    }

    public function loadingStop()
    {
        return $this->hasOne(TripStop::class)->where('stop_type', 'loading')->orderBy('stop_order');
    }

    public function finalStop()
    {
        return $this->hasOne(TripStop::class)->orderByDesc('stop_order');
    }

    public function getRouteStopsLabelAttribute(): string
    {
        $stops = $this->relationLoaded('stops') ? $this->stops : $this->stops()->get();

        return $stops->isNotEmpty()
            ? $stops->pluck('location')->implode(' to ')
            : $this->origin_location.' to '.$this->destination_location;
    }

    public function getLoadTypeLabelAttribute(): string
    {
        return strtoupper($this->load_type ?? 'ftl');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function dispatcher()
    {
        return $this->belongsTo(User::class, 'dispatcher_id');
    }

    public function parentTrip()
    {
        return $this->belongsTo(Trip::class, 'parent_trip_id');
    }

    public function childTrips()
    {
        return $this->hasMany(Trip::class, 'parent_trip_id');
    }

    public function handoffFrom()
    {
        return $this->belongsTo(Trip::class, 'handoff_from_trip_id');
    }

    public function handoffTo()
    {
        return $this->belongsTo(Trip::class, 'handoff_to_trip_id');
    }

    public function handoffs()
    {
        return $this->hasMany(TripHandoff::class, 'from_trip_id')
            ->orWhere('to_trip_id', $this->id);
    }

    public function statusHistory()
    {
        return $this->hasMany(TripStatusHistory::class);
    }

    public function gpsLogs()
    {
        return $this->hasMany(GpsTrackingLog::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function advances()
    {
        return $this->hasMany(DriverAdvance::class);
    }

    public function proofOfDelivery()
    {
        return $this->hasOne(ProofOfDelivery::class);
    }

    public function preTripInspection()
    {
        return $this->hasOne(DriverPreTripInspection::class);
    }

    public function sosAlerts()
    {
        return $this->hasMany(DriverSosAlert::class);
    }

    public function exceptionReports()
    {
        return $this->hasMany(TripExceptionReport::class);
    }

    public function customsClearances()
    {
        return $this->belongsToMany(CustomsClearance::class, 'customs_clearance_trips');
    }

    public function financials()
    {
        return $this->hasOne(TripFinancial::class);
    }

    public function departure()
    {
        return $this->hasOne(Departure::class);
    }

    // Accessors
    public function getProgressPercentAttribute(): float
    {
        if (!$this->route_distance_km || !$this->actual_distance_km) {
            return 0;
        }
        return min(100, ($this->actual_distance_km / $this->route_distance_km) * 100);
    }

    public function getIsDelayedAttribute(): bool
    {
        if (!$this->planned_arrival || in_array($this->status, ['delivered', 'completed', 'cancelled'], true)) {
            return false;
        }
        return now()->greaterThan($this->planned_arrival);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'planned' => 'secondary',
            'in_transit' => 'primary',
            'arrived' => 'warning',
            'delivered' => 'success',
            'completed' => 'success',
            'incident' => 'danger',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'planned' => 'Planned',
            'in_transit' => 'In transit',
            'arrived' => 'Arrived',
            'delivered' => 'Delivered',
            'completed' => 'Completed',
            'incident' => 'Incident',
            'cancelled' => 'Cancelled',
            default => Str::headline((string) $this->status),
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['delivered', 'completed', 'cancelled']);
    }

    public function scopeByVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    public function scopeByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    public function scopeDelayed($query)
    {
        return $query->where('planned_arrival', '<', now())
                     ->whereNotIn('status', ['delivered', 'completed', 'cancelled']);
    }

    public function scopeAtBorder($query)
    {
        return $query->where('status', 'incident');
    }
}

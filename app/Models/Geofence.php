<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Geofence extends Model
{
    use HasFactory;

    protected $table = 'geofences';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'name', 'type', 'center_lat', 'center_lng',
        'radius_meters', 'polygon_points', 'alert_on_entry', 'alert_on_exit', 'is_active'
    ];

    protected $casts = [
        'id' => 'string',
        'tenant_id' => 'string',
        'center_lat' => 'decimal:8',
        'center_lng' => 'decimal:8',
        'radius_meters' => 'decimal:2',
        'polygon_points' => 'array',
        'alert_on_entry' => 'boolean',
        'alert_on_exit' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // Check if a point is inside the geofence
    public function containsPoint(float $lat, float $lng): bool
    {
        if ($this->type === 'circle') {
            $distance = $this->haversineDistance($lat, $lng, $this->center_lat, $this->center_lng);
            return $distance <= $this->radius_meters;
        }

        if ($this->type === 'polygon' && $this->polygon_points) {
            return $this->pointInPolygon($lat, $lng, $this->polygon_points);
        }

        return false;
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function pointInPolygon(float $lat, float $lng, array $polygon): bool
    {
        $inside = false;
        $j = count($polygon) - 1;

        for ($i = 0; $i < count($polygon); $i++) {
            $lat1 = $polygon[$i]['lat'];
            $lng1 = $polygon[$i]['lng'];
            $lat2 = $polygon[$j]['lat'];
            $lng2 = $polygon[$j]['lng'];

            if (($lng1 > $lng) != ($lng2 > $lng) &&
                ($lat < ($lat2 - $lat1) * ($lng - $lng1) / ($lng2 - $lng1) + $lat1)) {
                $inside = !$inside;
            }
            $j = $i;
        }

        return $inside;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

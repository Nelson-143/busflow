<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomsClearanceTrip extends Model
{
    use HasFactory;

    protected $table = 'customs_clearance_trips';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'customs_clearance_id', 'trip_id'
    ];

    protected $casts = [
        'id' => 'string',
        'customs_clearance_id' => 'string',
        'trip_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customsClearance()
    {
        return $this->belongsTo(CustomsClearance::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}

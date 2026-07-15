<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DepartureSeat extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'departure_id', 'seat_layout_seat_id', 'seat_number', 'seat_type', 'price_zone', 'fare', 'currency', 'status', 'held_until', 'held_by_session_id', 'blocked_at', 'blocked_by', 'block_reason'];
    protected $casts = ['fare' => 'decimal:2', 'held_until' => 'datetime', 'blocked_at' => 'datetime'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function departure() { return $this->belongsTo(Departure::class); }
    public function layoutSeat() { return $this->belongsTo(SeatLayoutSeat::class, 'seat_layout_seat_id'); }
    public function blocker() { return $this->belongsTo(User::class, 'blocked_by'); }
}

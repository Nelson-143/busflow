<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SeatLayoutSeat extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'seat_layout_id', 'seat_number', 'deck', 'row', 'column', 'seat_type', 'price_zone', 'features', 'is_sellable'];
    protected $casts = ['deck' => 'integer', 'row' => 'integer', 'column' => 'integer', 'features' => 'array', 'is_sellable' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function layout() { return $this->belongsTo(SeatLayout::class, 'seat_layout_id'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeatLayout extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['tenant_id', 'name', 'deck_count', 'row_count', 'column_count', 'seat_count', 'layout_metadata', 'is_active', 'created_by'];
    protected $casts = ['deck_count' => 'integer', 'row_count' => 'integer', 'column_count' => 'integer', 'seat_count' => 'integer', 'layout_metadata' => 'array', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function seats() { return $this->hasMany(SeatLayoutSeat::class)->orderBy('deck')->orderBy('row')->orderBy('column'); }
    public function busProfiles() { return $this->hasMany(BusProfile::class, 'default_seat_layout_id'); }
}

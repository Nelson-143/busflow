<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OperatorStorefront extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'slug', 'custom_domain', 'display_name', 'logo_url', 'primary_color', 'accent_color', 'support_phone', 'support_email', 'welcome_message', 'boarding_note', 'refund_policy', 'terms_url', 'maximum_advance_booking_days', 'seat_hold_minutes', 'allow_guest_booking', 'is_published', 'updated_by'];
    protected $casts = ['maximum_advance_booking_days' => 'integer', 'seat_hold_minutes' => 'integer', 'allow_guest_booking' => 'boolean', 'is_published' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function updater() { return $this->belongsTo(User::class, 'updated_by'); }
    public function getBookingUrlAttribute(): string { return route('operator.booking.show', $this->slug); }
}

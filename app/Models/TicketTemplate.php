<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TicketTemplate extends Model
{
    use HasUuids;

    public const FIELDS = [
        'operator_name' => 'Operator name', 'ticket_number' => 'Ticket number', 'booking_reference' => 'Booking reference',
        'qr_code' => 'QR code', 'passenger_name' => 'Passenger name', 'passenger_phone' => 'Passenger phone',
        'origin' => 'Origin', 'destination' => 'Destination', 'departure_date' => 'Departure date',
        'departure_time' => 'Departure time', 'boarding_point' => 'Boarding point', 'seat_number' => 'Seat number',
        'bus_registration' => 'Bus registration', 'fare' => 'Fare', 'payment_status' => 'Payment status',
        'support_contact' => 'Support contact', 'boarding_instructions' => 'Boarding instructions',
    ];

    protected $fillable = ['tenant_id', 'name', 'sample_path', 'sample_original_name', 'sample_mime', 'field_mapping', 'render_settings', 'is_active', 'updated_by'];
    protected $casts = ['field_mapping' => 'array', 'render_settings' => 'array', 'is_active' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function updater() { return $this->belongsTo(User::class, 'updated_by'); }
}

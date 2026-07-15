<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerProfile extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'customer_id', 'portal_user_id', 'account_manager_id',
        'registration_number', 'industry', 'website', 'contact_person', 'contact_title',
        'alternative_phone', 'address_line_1', 'address_line_2', 'city', 'country',
        'postal_code', 'default_origin', 'default_destination', 'preferred_carrier',
        'special_instructions', 'payment_terms_type', 'auto_hold_overdue',
        'allow_self_booking', 'allow_live_tracking', 'allow_document_upload',
        'portal_welcome_sent', 'credit_hold_notes', 'created_by',
    ];

    protected $casts = [
        'auto_hold_overdue' => 'boolean',
        'allow_self_booking' => 'boolean',
        'allow_live_tracking' => 'boolean',
        'allow_document_upload' => 'boolean',
        'portal_welcome_sent' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function portalUser()
    {
        return $this->belongsTo(User::class, 'portal_user_id');
    }

    public function accountManager()
    {
        return $this->belongsTo(User::class, 'account_manager_id');
    }
}

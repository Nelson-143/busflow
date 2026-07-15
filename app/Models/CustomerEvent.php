<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerEvent extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'customer_id', 'event_type', 'notes', 'details', 'created_by',
    ];

    protected $casts = ['details' => 'array'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

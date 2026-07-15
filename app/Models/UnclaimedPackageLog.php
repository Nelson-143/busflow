<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnclaimedPackageLog extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'waybill_id',
        'action',
        'recipient_name',
        'recipient_phone',
        'message',
        'amount',
        'currency',
        'action_at',
        'notes',
        'meta',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'action_at' => 'datetime',
        'meta' => 'array',
    ];

    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

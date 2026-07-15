<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaybillStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'waybill_status_history';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tenant_id',
        'waybill_id',
        'from_status',
        'to_status',
        'notes',
        'meta',
        'changed_by',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopRequestItem extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'workshop_request_id', 'spare_part_id',
        'quantity_requested', 'quantity_approved', 'quantity_purchased',
        'quantity_installed', 'unit_cost', 'total_cost', 'status', 'notes',
    ];

    protected $casts = [
        'quantity_requested' => 'integer',
        'quantity_approved' => 'integer',
        'quantity_purchased' => 'integer',
        'quantity_installed' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function workshopRequest()
    {
        return $this->belongsTo(WorkshopRequest::class);
    }

    public function part()
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }
}

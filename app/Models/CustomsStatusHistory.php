<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomsStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'customs_status_history';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'customs_clearance_id', 'status', 'changed_by', 'notes'
    ];

    protected $casts = [
        'id' => 'string',
        'customs_clearance_id' => 'string',
        'changed_by' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customsClearance()
    {
        return $this->belongsTo(CustomsClearance::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

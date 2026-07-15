<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMemberEvent extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'user_id', 'event_type', 'from_role',
        'to_role', 'reason', 'details', 'changed_by',
    ];

    protected $casts = ['details' => 'array'];

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

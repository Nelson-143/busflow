<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceDefect extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'tenant_id', 'maintenance_log_id', 'category',
        'component', 'problem', 'severity', 'action_required',
        'photo_path', 'status', 'created_by',
    ];

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

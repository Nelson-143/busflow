<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BorderPost extends Model
{
    use HasFactory;

    protected $table = 'border_posts';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'name', 'country', 'lat', 'lng', 'operating_hours', 'is_one_stop_border'
    ];

    protected $casts = [
        'id' => 'string',
        'lat' => 'decimal:8',
        'lng' => 'decimal:8',
        'is_one_stop_border' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customsClearances()
    {
        return $this->hasMany(CustomsClearance::class);
    }

    // Scopes
    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }
}

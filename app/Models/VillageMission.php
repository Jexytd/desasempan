<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageMission extends Model
{
    protected $fillable = [
        'village_vision_id',
        'mission',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function vision()
    {
        return $this->belongsTo(VillageVision::class);
    }
}

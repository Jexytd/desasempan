<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class VillageHead extends VillageOfficial
{
    protected $table = 'village_officials';

    protected static function booted()
    {
        static::addGlobalScope('head', function (Builder $builder) {
            $builder->where('position_type', 'head');
        });

        static::creating(function ($model) {
            $model->position_type = 'head';
            if (empty($model->position)) {
                $model->position = 'Kepala Desa';
            }
        });
    }
}

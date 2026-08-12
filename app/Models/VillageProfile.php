<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $fillable = [
        'village_name',
        'district',
        'regency',
        'province',
        'postal_code',
        'area_size',
        'num_hamlets',
        'num_rw',
        'num_rt',
        'altitude',
    ];
}

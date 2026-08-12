<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriStatistik extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'nama',
        'sumber',
        'order',
    ];
}

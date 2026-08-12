<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistikKependudukanFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun',
        'kategori_slug',
        'file_path',
    ];
}

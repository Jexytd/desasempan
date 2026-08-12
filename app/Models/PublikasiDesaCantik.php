<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublikasiDesaCantik extends Model
{
    use HasFactory;

    protected $table = 'publikasi_desa_cantiks';

    protected $fillable = [
        'judul',
        'cover',
        'jadwal_rilis',
        'status_rilis',
        'file_publikasi',
        'deskripsi',
        'download_count',
        'is_active',
    ];

    protected $casts = [
        'jadwal_rilis' => 'date',
        'is_active' => 'boolean',
    ];
}

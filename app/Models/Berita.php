<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    
    protected $fillable = [
        'judul',
        'slug',
        'konten',
        'kategori',
        'gambar',
        'penulis',
        'tanggal_publikasi',
        'status',
        'views_count',
    ];
    
    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
    
    protected static function booted(): void
    {
        static::creating(function (Berita $berita) {
            if (empty($berita->slug) && !empty($berita->judul)) {
                $berita->slug = \Illuminate\Support\Str::slug($berita->judul);
            }
        });

        static::updating(function (Berita $berita) {
            if (empty($berita->slug) && !empty($berita->judul)) {
                $berita->slug = \Illuminate\Support\Str::slug($berita->judul);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
    
    public function scopeLatest($query)
    {
        return $query->orderBy('tanggal_publikasi', 'desc');
    }
    
    public function getExcerptAttribute()
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->konten), 150);
    }
}

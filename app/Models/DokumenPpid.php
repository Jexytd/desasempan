<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DokumenPpid extends Model
{
    protected $table = 'dokumen_ppid';
    
    protected $fillable = [
        'nama_dokumen',
        'deskripsi',
        'kategori',
        'file_path',
        'file_type',
        'file_size',
        'downloads_count',
        'tanggal_upload',
    ];
    
    protected $casts = [
        'tanggal_upload' => 'date',
    ];
    
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }
    
    public function getFileSizeFormattedAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    public function incrementDownloads()
    {
        $this->increment('downloads_count');
    }
    
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}

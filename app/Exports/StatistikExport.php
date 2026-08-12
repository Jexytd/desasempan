<?php

namespace App\Exports;

use App\Models\KategoriStatistik;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Exportable;

class StatistikExport implements WithMultipleSheets
{
    use Exportable;

    protected $tahun;

    public function __construct(int $tahun)
    {
        $this->tahun = $tahun;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Ambil semua record kategori langsung dari database berdasarkan urutan 'order'
        $categories = KategoriStatistik::orderBy('order')->get();

        // Buat 1 Sheet Excel untuk setiap kategori yang ada di tabel kategori_statistiks
        foreach ($categories as $kategori) {
            $sheets[] = new StatistikKategoriSheet($this->tahun, $kategori->slug, $kategori->nama);
        }

        return $sheets;
    }
}
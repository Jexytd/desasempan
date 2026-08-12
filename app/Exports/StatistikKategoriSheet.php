<?php

namespace App\Exports;

use App\Models\StatistikKependudukan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class StatistikKategoriSheet implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    protected $tahun;
    protected $slug;
    protected $nama;

    public function __construct(int $tahun, string $slug, string $nama)
    {
        $this->tahun = $tahun;
        $this->slug = $slug;
        $this->nama = $nama;
    }

    public function query()
    {
        return StatistikKependudukan::query()
            ->where('tahun', $this->tahun)
            ->where('kategori', $this->slug)
            ->orderBy('order')
            ->orderBy('id');
    }

    public function headings(): array
    {
        if ($this->slug === 'wilayah') {
            return ['No', 'Wilayah', 'RT', 'Jumlah Total', 'Tahun'];
        }

        return ['No', 'Uraian / Label', 'Laki-Laki', 'Perempuan', 'Jumlah Total', 'Tahun'];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        if ($this->slug === 'wilayah') {
            return [
                $no,
                $row->label ?? '-',
                $row->sub_label ?? '-',
                $row->jumlah_total ?? 0,
                $row->tahun ?? $this->tahun,
            ];
        }

        return [
            $no,
            $row->label ?? '-',
            $row->jumlah_laki ?? 0,
            $row->jumlah_perempuan ?? 0,
            $row->jumlah_total ?? 0,
            $row->tahun ?? $this->tahun,
        ];
    }

    public function title(): string
    {
        // Karakter ilegal pada nama Sheet Excel disanitasi & dibatasi maks 31 karakter
        $cleanTitle = str_replace(['*', ':', '?', '/', '\\', '[', ']'], '', $this->nama);
        return substr($cleanTitle, 0, 31);
    }
}
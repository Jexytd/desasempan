<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageStat extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'data' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(function ($model) {
            static::syncToStatistikKependudukan($model);
        });

        static::deleted(function ($model) {
            StatistikKependudukan::where('kategori', $model->category)
                ->where('tahun', $model->year)
                ->delete();
            StatistikKependudukan::syncToInfographic();
        });
    }

    public static function syncToStatistikKependudukan(self $model): void
    {
        $category = $model->category;
        $year     = (int) $model->year;
        $data     = $model->data ?? [];

        // Fetch category model to get sumber
        $katModel = KategoriStatistik::where('slug', $category)->first();
        $sumber = $katModel ? $katModel->sumber : null;

        // Delete existing records for this category and year
        StatistikKependudukan::where('kategori', $category)
            ->where('tahun', $year)
            ->delete();

        if (is_array($data) && count($data) > 0) {
            $itemOrder = 1;
            foreach ($data as $item) {
                if (!is_array($item)) continue;

                $label = '';
                $subLabel = null;
                $jumlahLaki = 0;
                $jumlahPerempuan = 0;
                $jumlahTotal = 0;
                $extraData = array_merge($item, array_filter(['sumber' => $sumber]));

                if (isset($item['dusun'])) {
                    if (isset($item['jumlah_rt'])) {
                        $label = $item['dusun'];
                        $jumlahTotal = (float) $item['jumlah_rt'];
                    } elseif (isset($item['rt'])) {
                        $label = $item['dusun'];
                        $subLabel = $item['rt'];
                        $jumlahTotal = 1;
                    } elseif (isset($item['status'])) {
                        $label = $item['status'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                        if (isset($item['catatan'])) {
                            $subLabel = $item['catatan'];
                        }
                    } elseif (isset($item['bahan'])) {
                        $label = $item['bahan'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                    } elseif (isset($item['sumber'])) {
                        $label = $item['sumber'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                    } elseif (isset($item['fasilitas'])) {
                        $label = $item['fasilitas'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                    }
                } elseif (isset($item['wilayah'])) {
                    $label = $item['wilayah'];
                    $jumlahTotal = (float) ($item['luas_ha'] ?? 0);
                } elseif (isset($item['jenis_kelamin'])) {
                    $label = $item['jenis_kelamin'];
                    if (isset($item['jumlah'])) {
                        $jumlahTotal = (float) $item['jumlah'];
                    } else {
                        $jumlahTotal = (float) ($item[(string)$year] ?? $item['2025'] ?? 0);
                    }
                } elseif (isset($item['interval_umur'])) {
                    $label = $item['interval_umur'];
                    $jumlahTotal = (float) ($item[(string)$year] ?? $item['2025'] ?? 0);
                } elseif (isset($item['agama'])) {
                    $label = $item['agama'];
                    $jumlahTotal = (float) ($item[(string)$year] ?? $item['2025'] ?? 0);
                } elseif (isset($item['kategori'])) {
                    $label = $item['kategori'];
                    $jumlahTotal = (float) ($item[(string)$year] ?? $item['2025'] ?? 0);
                } elseif (isset($item['tingkat'])) {
                    $label = $item['tingkat'];
                    $jumlahLaki = (float) ($item["{$year}_L"] ?? $item['2025_L'] ?? 0);
                    $jumlahPerempuan = (float) ($item["{$year}_P"] ?? $item['2025_P'] ?? 0);
                    $jumlahTotal = $jumlahLaki + $jumlahPerempuan;
                } elseif (isset($item['sarana'])) {
                    $label = $item['sarana'];
                    $jumlahTotal = (float) ($item['jumlah_unit'] ?? $item['jumlah'] ?? 0);
                } elseif (isset($item['pekerjaan'])) {
                    $label = $item['pekerjaan'];
                    $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                } elseif (isset($item['sektor'])) {
                    $label = $item['sektor'];
                    $jumlahTotal = (float) ($item['jumlah_keluarga'] ?? 0);
                } elseif (isset($item['komoditas'])) {
                    $label = $item['komoditas'];
                    $subLabel = "Luas: " . ($item['luas_ha'] ?? 0) . " Ha, Prod: " . ($item['produktivitas_ton_ha'] ?? 0) . " Ton/Ha";
                    $jumlahTotal = (float) ($item['luas_ha'] ?? 0);
                } elseif (isset($item['lembaga'])) {
                    $label = $item['lembaga'];
                    $jumlahTotal = (float) ($item['jumlah'] ?? 0);
                } elseif (isset($item['prasarana'])) {
                    $label = $item['prasarana'];
                    $jumlahTotal = (float) ($item['jumlah_unit'] ?? 0);
                } else {
                    // Fallback for any other custom array format
                    $label = $item['label'] ?? $item['nama'] ?? $item['title'] ?? reset($item);
                    $jumlahTotal = (float) ($item['jumlah'] ?? $item['total'] ?? $item['jumlah_total'] ?? 0);
                }

                if ($label !== '') {
                    StatistikKependudukan::create([
                        'tahun'            => $year,
                        'kategori'         => $category,
                        'label'            => (string) $label,
                        'sub_label'        => $subLabel,
                        'extra_data'       => $extraData,
                        'jumlah_laki'      => $jumlahLaki,
                        'jumlah_perempuan' => $jumlahPerempuan,
                        'jumlah_total'     => $jumlahTotal,
                        'order'            => $itemOrder++,
                    ]);
                }
            }
        }

        StatistikKependudukan::syncToInfographic();
    }
}

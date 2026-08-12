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
        $year     = $model->year;
        $data     = $model->data ?? [];

        if ($category === 'wilayah') {
            $items = $data['wilayah_items'] ?? [];
            
            // Hapus record lama untuk kategori & tahun ini
            StatistikKependudukan::where('kategori', 'wilayah')
                ->where('tahun', $year)
                ->delete();

            if (is_array($items) && count($items) > 0) {
                foreach ($items as $index => $item) {
                    // Hitung jumlah RT dari rt_list (dipisah koma), default 0
                    $rtListStr = $item['rt_list'] ?? '';
                    $rtCount   = $rtListStr
                        ? count(array_filter(array_map('trim', explode(',', $rtListStr))))
                        : 0;

                    StatistikKependudukan::create([
                        'tahun'            => $year,
                        'kategori'         => 'wilayah',
                        'label'            => $item['dusun_name'] ?? 'Dusun ' . ($index + 1),
                        'sub_label'        => $rtListStr ?: null,
                        'extra_data'       => [
                            'rt_list'  => $rtListStr ?: null,
                            'rw_list'  => $item['rw_list'] ?? null,
                            'rt_count' => $rtCount,
                        ],
                        'jumlah_laki'      => 0,
                        'jumlah_perempuan' => 0,
                        'jumlah_total'     => $rtCount, // total RT sebagai jumlah_total untuk keperluan summary
                        'order'            => $index + 1,
                    ]);
                }
            }
        } elseif ($category === 'penduduk') {
            StatistikKependudukan::where('kategori', 'penduduk')->where('tahun', $year)->delete();
            $male   = (int) ($data['male_total'] ?? 0);
            $female = (int) ($data['female_total'] ?? 0);
            $total  = $data['population_total'] ?? ($male + $female);

            StatistikKependudukan::create([
                'tahun'            => $year,
                'kategori'         => 'penduduk',
                'label'            => 'Total Penduduk',
                'jumlah_laki'      => $male,
                'jumlah_perempuan' => $female,
                'jumlah_total'     => $total,
                'order'            => 1,
            ]);
        } elseif ($category === 'usia') {
            StatistikKependudukan::where('kategori', 'usia')->where('tahun', $year)->delete();
            $ageMap = [
                'age_under_7' => '< 7 Tahun',
                'age_7_18'    => '7-18 Tahun',
                'age_19_55'   => '19-55 Tahun',
                'age_56_plus' => '≥56 Tahun',
            ];
            $order = 1;
            foreach ($ageMap as $key => $label) {
                if (isset($data[$key])) {
                    StatistikKependudukan::create([
                        'tahun'        => $year,
                        'kategori'     => 'usia',
                        'label'        => $label,
                        'jumlah_total' => (int) $data[$key],
                        'order'        => $order++,
                    ]);
                }
            }
        } elseif ($category === 'pendidikan') {
            StatistikKependudukan::where('kategori', 'pendidikan')->where('tahun', $year)->delete();
            $eduMap = [
                'edu_sd'    => 'SD / Sederajat',
                'edu_smp'   => 'SMP / Sederajat',
                'edu_sma'   => 'SMA / Sederajat',
                'edu_d3'    => 'D3 / Diploma',
                'edu_s1'    => 'S1 / Sarjana',
                'edu_s2_s3' => 'S2 / S3',
            ];
            $order = 1;
            foreach ($eduMap as $key => $label) {
                if (isset($data[$key])) {
                    StatistikKependudukan::create([
                        'tahun'        => $year,
                        'kategori'     => 'pendidikan',
                        'label'        => $label,
                        'jumlah_total' => (int) $data[$key],
                        'order'        => $order++,
                    ]);
                }
            }
        } elseif ($category === 'pekerjaan') {
            StatistikKependudukan::where('kategori', 'pekerjaan')->where('tahun', $year)->delete();
            $occMap = [
                'occ_petani'     => 'Petani / Pekebun',
                'occ_wiraswasta' => 'Wiraswasta / Pedagang',
                'occ_pns'        => 'PNS / TNI / Polri',
                'occ_buruh'      => 'Buruh / Swasta',
                'occ_lainnya'    => 'Lainnya',
            ];
            $order = 1;
            foreach ($occMap as $key => $label) {
                if (isset($data[$key])) {
                    StatistikKependudukan::create([
                        'tahun'        => $year,
                        'kategori'     => 'pekerjaan',
                        'label'        => $label,
                        'jumlah_total' => (int) $data[$key],
                        'order'        => $order++,
                    ]);
                }
            }
        } elseif ($category === 'agama') {
            StatistikKependudukan::where('kategori', 'agama')->where('tahun', $year)->delete();
            $relMap = [
                'religion_islam'   => 'Islam',
                'religion_kristen' => 'Kristen',
                'religion_katolik' => 'Katolik',
                'religion_hindu'   => 'Hindu',
                'religion_buddha'  => 'Buddha',
            ];
            $order = 1;
            foreach ($relMap as $key => $label) {
                if (isset($data[$key])) {
                    StatistikKependudukan::create([
                        'tahun'        => $year,
                        'kategori'     => 'agama',
                        'label'        => $label,
                        'jumlah_total' => (int) $data[$key],
                        'order'        => $order++,
                    ]);
                }
            }
        }

        StatistikKependudukan::syncToInfographic();
    }
}

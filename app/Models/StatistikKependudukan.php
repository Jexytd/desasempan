<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistikKependudukan extends Model
{
    use HasFactory;

    protected $table = 'statistik_kependudukans';

    protected $fillable = [
        'tahun',
        'kategori',
        'label',
        'sub_label',
        'extra_data',
        'jumlah_laki',
        'jumlah_perempuan',
        'jumlah_total',
        'order',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'jumlah_laki' => 'integer',
        'jumlah_perempuan' => 'integer',
        'jumlah_total' => 'integer',
        'order' => 'integer',
        'extra_data' => 'array',
    ];
    protected static function booted(): void
    {
        static::saved(function () {
            static::syncToInfographic();
        });
        static::deleted(function () {
            static::syncToInfographic();
        });
    }

    public static function syncToInfographic(): void
    {
        $infographic = Infographic::first();
        if (!$infographic) {
            $infographic = new Infographic();
        }

        // Agama / Population sums
        $maleTotal = static::where('kategori', 'agama')->sum('jumlah_laki');
        $femaleTotal = static::where('kategori', 'agama')->sum('jumlah_perempuan');
        
        if ($maleTotal > 0 || $femaleTotal > 0) {
            $infographic->male_total = $maleTotal;
            $infographic->female_total = $femaleTotal;
            $infographic->population_total = $maleTotal + $femaleTotal;
            if ($infographic->households_total > 0) {
                $infographic->avg_people_per_household = round($infographic->population_total / $infographic->households_total, 1);
            }
        }

        // Wilayah (Dusun & RT)
        $dusunCount = static::where('kategori', 'wilayah')->count();
        $rtSum = static::where('kategori', 'wilayah')->sum('jumlah_total');
        if ($dusunCount > 0) {
            $infographic->dusun_total = $dusunCount;
        }
        if ($rtSum > 0) {
            $infographic->rt_total = $rtSum;
        }

        // Usia
        $age0_14 = static::where('kategori', 'usia')
            ->where(function($q) {
                $q->where('label', 'like', '%0%')
                  ->orWhere('label', 'like', '%5%')
                  ->orWhere('label', 'like', '%14%')
                  ->orWhere('label', 'like', '%Anak%');
            })->sum('jumlah_total');

        $age15_64 = static::where('kategori', 'usia')
            ->where('label', 'like', '%15%')
            ->sum('jumlah_total');

        $age65Plus = static::where('kategori', 'usia')
            ->where(function($q) {
                $q->where('label', 'like', '%65%')
                  ->orWhere('label', 'like', '%Lanjut%');
            })->sum('jumlah_total');

        if ($age0_14 > 0) $infographic->age_0_14 = $age0_14;
        if ($age15_64 > 0) $infographic->age_15_64 = $age15_64;
        if ($age65Plus > 0) $infographic->age_65_plus = $age65Plus;

        // Pendidikan
        $eduSd = static::where('kategori', 'pendidikan')
            ->where('label', 'like', '%SD%')->sum('jumlah_total');
        $eduSmp = static::where('kategori', 'pendidikan')
            ->where(function($q) { $q->where('label', 'like', '%SMP%')->orWhere('label', 'like', '%SLTP%'); })->sum('jumlah_total');
        $eduSma = static::where('kategori', 'pendidikan')
            ->where(function($q) { $q->where('label', 'like', '%SMA%')->orWhere('label', 'like', '%SLTA%'); })->sum('jumlah_total');
        $eduD3 = static::where('kategori', 'pendidikan')
            ->where(function($q) { $q->where('label', 'like', '%D3%')->orWhere('label', 'like', '%Diploma%'); })->sum('jumlah_total');
        $eduS1 = static::where('kategori', 'pendidikan')
            ->where(function($q) { $q->where('label', 'like', '%S1%')->orWhere('label', 'like', '%Strata I%'); })->sum('jumlah_total');
        $eduS2S3 = static::where('kategori', 'pendidikan')
            ->where(function($q) { $q->where('label', 'like', '%S2%')->orWhere('label', 'like', '%S3%'); })->sum('jumlah_total');

        if ($eduSd > 0) $infographic->edu_sd = $eduSd;
        if ($eduSmp > 0) $infographic->edu_smp = $eduSmp;
        if ($eduSma > 0) $infographic->edu_sma = $eduSma;
        if ($eduD3 > 0) $infographic->edu_d3 = $eduD3;
        if ($eduS1 > 0) $infographic->edu_s1 = $eduS1;
        if ($eduS2S3 > 0) $infographic->edu_s2_s3 = $eduS2S3;

        // Agama
        $relIslam = static::where('kategori', 'agama')->where('label', 'like', '%Islam%')->sum('jumlah_total');
        $relKristen = static::where('kategori', 'agama')->where(function($q) { $q->where('label', 'like', '%Kristen%')->orWhere('label', 'like', '%Protestan%'); })->sum('jumlah_total');
        $relKatolik = static::where('kategori', 'agama')->where('label', 'like', '%Katolik%')->sum('jumlah_total');
        $relHindu = static::where('kategori', 'agama')->where('label', 'like', '%Hindu%')->sum('jumlah_total');
        $relBuddha = static::where('kategori', 'agama')->where('label', 'like', '%Buddha%')->sum('jumlah_total');

        if ($relIslam > 0) $infographic->religion_islam = $relIslam;
        if ($relKristen > 0) $infographic->religion_kristen = $relKristen;
        if ($relKatolik > 0) $infographic->religion_katolik = $relKatolik;
        if ($relHindu > 0) $infographic->religion_hindu = $relHindu;
        if ($relBuddha > 0) $infographic->religion_buddha = $relBuddha;

        // Pekerjaan
        $occPetani = static::where('kategori', 'pekerjaan')->where(function($q) { $q->where('label', 'like', '%Petani%')->orWhere('label', 'like', '%Pekebun%'); })->sum('jumlah_total');
        $occWiraswasta = static::where('kategori', 'pekerjaan')->where(function($q) { $q->where('label', 'like', '%Wiraswasta%')->orWhere('label', 'like', '%Dagang%'); })->sum('jumlah_total');
        $occPns = static::where('kategori', 'pekerjaan')->where(function($q) { $q->where('label', 'like', '%PNS%')->orWhere('label', 'like', '%Pegawai Negeri%'); })->sum('jumlah_total');
        $occBuruh = static::where('kategori', 'pekerjaan')
            ->where('label', 'like', '%Buruh%')
            ->where('label', 'not like', '%Petani%')
            ->sum('jumlah_total');
        $totalPekerjaan = static::where('kategori', 'pekerjaan')->sum('jumlah_total');
        $occLainnya = max(0, $totalPekerjaan - $occPetani - $occWiraswasta - $occPns - $occBuruh);

        if ($occPetani > 0) $infographic->occ_petani = max(0, $occPetani);
        if ($occWiraswasta > 0) $infographic->occ_wiraswasta = max(0, $occWiraswasta);
        if ($occPns > 0) $infographic->occ_pns = max(0, $occPns);
        if ($occBuruh > 0) $infographic->occ_buruh = max(0, $occBuruh);
        if ($occLainnya > 0) $infographic->occ_lainnya = max(0, $occLainnya);

        $infographic->save();

        // Infographic updated successfully.
    }
}

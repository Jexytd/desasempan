<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StatistikKependudukan;
use App\Models\VillageStat;

class SeedWilayahFromLegacy extends Command
{
    protected $signature = 'village-stats:migrate-legacy';
    protected $description = 'Migrasi data lama statistik kependudukan ke VillageStat';

    public function handle()
    {
        $years = StatistikKependudukan::select('tahun')
            ->distinct()
            ->pluck('tahun')
            ->toArray();

        foreach ($years as $year) {
            $wilayahRows = StatistikKependudukan::where('kategori', 'wilayah')
                ->where('tahun', $year)
                ->orderBy('order')
                ->get();

            if ($wilayahRows->isNotEmpty()) {
                $wilayahItems = [];
                foreach ($wilayahRows as $row) {
                    $wilayahItems[] = [
                        'dusun_name' => $row->label,
                        'rt_list'    => $row->sub_label,
                        'rw_list'    => null,
                    ];
                }

                VillageStat::updateOrCreate(
                    ['category' => 'wilayah', 'year' => $year],
                    ['data' => ['wilayah_items' => $wilayahItems]]
                );

                $this->info("Wilayah {$year} berhasil dimigrasi (" . count($wilayahItems) . " dusun).");
            }
        }

        $this->info('Migrasi selesai!');
        return self::SUCCESS;
    }
}


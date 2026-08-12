<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StatistikKependudukan;
use App\Models\VillageStat;

class MigrateStatistikCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'statistik:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate old Statistik Kependudukan data to new JSON VillageStat structure';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration...');

        // Clear existing VillageStats to prevent duplicates
        VillageStat::truncate();

        // Get all unique years
        $years = StatistikKependudukan::select('tahun')->distinct()->pluck('tahun');

        foreach ($years as $year) {
            $this->info("Processing year {$year}...");
            
            // Get data for this year
            $items = StatistikKependudukan::where('tahun', $year)->get();
            $grouped = $items->groupBy('kategori');

            foreach ($grouped as $kategori => $records) {
                $data = [];

                if ($kategori === 'penduduk') {
                    $row = $records->first(); // usually there's only one row for "penduduk"
                    if ($row) {
                        $data['population_total'] = $row->jumlah_total;
                        $data['male_total'] = $row->jumlah_laki;
                        $data['female_total'] = $row->jumlah_perempuan;
                    }
                } 
                elseif ($kategori === 'usia') {
                    $data['age_0_14'] = $records->whereIn('label', ['< 7 Tahun', '7 - 18 Tahun'])->sum('jumlah_total');
                    $data['age_15_64'] = $records->where('label', '19 - 55 Tahun')->sum('jumlah_total');
                    $data['age_65_plus'] = $records->where('label', '>= 56 Tahun')->sum('jumlah_total');
                }
                elseif ($kategori === 'pendidikan') {
                    $data['edu_sd'] = $records->where('label', 'Tamat SD / Sederajat')->sum('jumlah_total');
                    $data['edu_smp'] = $records->where('label', 'Tamat SMP / Sederajat')->sum('jumlah_total');
                    $data['edu_sma'] = $records->where('label', 'Tamat SMA / Sederajat')->sum('jumlah_total');
                    $data['edu_d3'] = $records->whereIn('label', ['Tamat D-1 / Sederajat', 'Tamat D-2 / Sederajat', 'Tamat D-3 / Sederajat'])->sum('jumlah_total');
                    $data['edu_s1'] = $records->where('label', 'Tamat S-1 / Sederajat')->sum('jumlah_total');
                    $data['edu_s2_s3'] = $records->where('label', 'Tamat S-2 / Sederajat')->sum('jumlah_total');
                }
                elseif ($kategori === 'pekerjaan') {
                    $data['occ_petani'] = $records->where('label', 'Petani/Buruh Tani/Nelayan')->sum('jumlah_total');
                    $data['occ_wiraswasta'] = $records->where('label', 'Wiraswasta')->sum('jumlah_total');
                    $data['occ_pns'] = $records->where('label', 'PNS dan TNI/Polri')->sum('jumlah_total');
                    $data['occ_lainnya'] = $records->where('label', 'Swasta')->sum('jumlah_total'); // Mapped swasta to lainnya for simplicity
                }
                elseif ($kategori === 'agama') {
                    $data['religion_islam'] = $records->where('label', 'Islam')->sum('jumlah_total');
                    $data['religion_kristen'] = $records->where('label', 'Kristen')->sum('jumlah_total');
                    $data['religion_katolik'] = $records->where('label', 'Katholik')->sum('jumlah_total');
                    $data['religion_hindu'] = $records->where('label', 'Hindu')->sum('jumlah_total');
                    $data['religion_buddha'] = $records->where('label', 'Budha')->sum('jumlah_total');
                }

                // If data was mapped, insert it
                if (!empty($data)) {
                    VillageStat::create([
                        'category' => $kategori,
                        'year' => $year,
                        'data' => $data,
                    ]);
                    $this->info("   - Migrated category: {$kategori}");
                }
            }
        }

        $this->info('Migration completed successfully!');
    }
}

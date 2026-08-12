<?php

namespace Database\Seeders;

use App\Models\VillageBoundary;
use App\Models\VillageHistory;
use App\Models\VillageMission;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use App\Models\VillageVision;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Village Profile
        VillageProfile::create([
            'village_name' => 'Desa Sempan',
            'district' => 'Kecamatan Pemali',
            'regency' => 'Kabupaten Bangka',
            'province' => 'Kepulauan Bangka Belitung',
            'postal_code' => '33255',
            'area_size' => '850 Ha',
            'num_hamlets' => 6,
            'num_rw' => 12,
            'num_rt' => 24,
            'altitude' => '15 mdpl',
        ]);

        // Seed Village History
        VillageHistory::create([
            'content' => '<p>Desa Sempan memiliki sejarah panjang yang berakar dari tradisi gotong royong masyarakatnya. Berawal dari pemukiman kecil para petani lada dan karet, desa ini tumbuh menjadi komunitas yang solid.</p><p>Nama "Sempan" konon diambil dari nama pohon besar yang dulu banyak tumbuh di wilayah ini dan menjadi tempat berteduh para musafir. Seiring berjalannya waktu, wilayah ini berkembang menjadi desa yang mandiri dengan tetap memegang teguh adat istiadat leluhur.</p><p>Hingga saat ini, Desa Sempan terus berbenah dan membangun, menyesuaikan diri dengan kemajuan zaman tanpa melupakan jati dirinya sebagai desa yang agamis dan berbudaya.</p>',
            'quote' => 'Jasmerah: Jangan Sekali-kali Meninggalkan Sejarah',
            'is_active' => true,
        ]);

        // Seed Village Vision
        $vision = VillageVision::create([
            'vision' => 'Terwujudnya Desa Sempan yang Maju, Mandiri, Sejahtera, dan Berakhlak Mulia berlandaskan Gotong Royong.',
            'is_active' => true,
        ]);

        // Seed Village Missions
        $missions = [
            'Mewujudkan pemerintahan desa yang jujur, transparan, dan akuntabel.',
            'Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan.',
            'Mengembangkan potensi ekonomi desa berbasis pertanian dan UMKM.',
            'Melestarikan nilai-nilai budaya dan kearifan lokal.',
            'Meningkatkan pembangunan infrastruktur desa yang merata dan berkelanjutan.',
        ];

        foreach ($missions as $index => $missionText) {
            VillageMission::create([
                'village_vision_id' => $vision->id,
                'mission' => $missionText,
                'order' => $index + 1,
                'is_active' => true,
            ]);
        }

        // Seed Village Boundaries
        VillageBoundary::create([
            'north' => 'Desa Air Ruay',
            'east' => 'Desa Penyamun',
            'south' => 'Desa Karya Makmur',
            'west' => 'Desa Air Duren',
            'is_active' => true,
        ]);

        // Seed Village Officials
        // Kepala Desa
        VillageOfficial::create([
            'name' => 'Budi Santoso',
            'position' => 'Kepala Desa',
            'position_type' => 'head',
            'description' => 'Menjabat sejak 2020',
            'photo' => null, // Placeholder, can be updated later
            'order' => 1,
            'is_active' => true,
        ]);

        // Sekretaris Desa
        VillageOfficial::create([
            'name' => 'Siti Aminah',
            'position' => 'Sekretaris Desa',
            'position_type' => 'secretary', // Assuming 'secretary' or 'staff' type, adjusting to model conventions if needed. Based on VillageOfficial model, it seems 'head' is specific, others might be 'staff' or similar. Let's check VillageHead model again. VillageHead enforces 'head'. Others are just VillageOfficial.
            'description' => 'Bertanggung jawab atas administrasi desa',
            'photo' => null,
            'order' => 2,
            'is_active' => true,
        ]);

        // Staffs / Kasi / Kaur
        $staffs = [
            ['name' => 'Ahmad Rizki', 'position' => 'Kasi Pemerintahan', 'desc' => 'Urusan pemerintahan dan kependudukan'],
            ['name' => 'Dewi Sartika', 'position' => 'Kasi Kesejahteraan', 'desc' => 'Urusan pembangunan dan kesejahteraan'],
            ['name' => 'Rudi Hartono', 'position' => 'Kaur Keuangan', 'desc' => 'Pengelolaan keuangan desa'],
            ['name' => 'Linda Permata', 'position' => 'Kaur Umum', 'desc' => 'Administrasi umum dan aset'],
            ['name' => 'Joko Susilo', 'position' => 'Kepala Dusun I', 'desc' => 'Koordinator wilayah Dusun I'],
            ['name' => 'Bambang Pamungkas', 'position' => 'Kepala Dusun II', 'desc' => 'Koordinator wilayah Dusun II'],
        ];

        foreach ($staffs as $index => $staff) {
            VillageOfficial::create([
                'name' => $staff['name'],
                'position' => $staff['position'],
                'position_type' => 'staff',
                'description' => $staff['desc'],
                'photo' => null,
                'order' => $index + 3,
                'is_active' => true,
            ]);
        }
    }
}

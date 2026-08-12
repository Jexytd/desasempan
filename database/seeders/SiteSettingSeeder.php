<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Desa Sempan',
                'site_description' => 'Desa yang berkomitmen untuk terus berkembang dan memberikan pelayanan terbaik kepada masyarakat.',
                'facebook_url' => 'https://facebook.com',
                'instagram_url' => 'https://instagram.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'youtube_url' => 'https://youtube.com',
                'email' => 'info@desasempan.go.id',
                'phone' => '081234567890',
                'address' => 'Jl. Utama Desa Sempan, Bangka',
                'working_hours_monday_thursday' => '08:00 - 15:00 WIB',
                'working_hours_friday' => '08:00 - 11:00 WIB',
                'working_hours_saturday_sunday' => 'Tutup',
                'copyright_year' => date('Y'),
                'copyright_text' => 'Desa Sempan. All Rights Reserved.',
            ]
        );
    }
}

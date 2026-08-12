<?php

namespace App\Livewire;

use Livewire\Component;

class VillageProfile extends Component
{
    public $villageData = [];
    public $statistics = [];
    public $news = [];
    public $gallery = [];
    
    public function mount()
    {
        // Initialize village data
        $this->villageData = [
            'name' => 'Desa Sempan',
            'tagline' => 'Desa yang Maju, Mandiri, dan Sejahtera',
            'address' => 'Jl. Raya Desa Sempan No. 123, Kecamatan Sempan',
            'phone' => '(0123) 456-7890',
            'email' => 'info@desasempan.id',
        ];
        
        // Initialize statistics
        $this->statistics = [
            ['icon' => 'users', 'number' => 5420, 'label' => 'Jumlah Penduduk'],
            ['icon' => 'home', 'number' => 1250, 'label' => 'Kepala Keluarga'],
            ['icon' => 'map-marked-alt', 'number' => 850, 'label' => 'Luas Wilayah (Ha)'],
            ['icon' => 'building', 'number' => 8, 'label' => 'Jumlah Dusun'],
        ];
    }
    
    public function render()
    {
        return view('village-profile')->layout('layouts.guest');
    }
}

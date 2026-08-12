<?php

namespace App\Filament\Resources\VillageStats\Pages;

use App\Filament\Resources\VillageStats\VillageStatResource;
use App\Models\KategoriStatistik;
use App\Models\VillageStat;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Filament\Resources\VillageStats\Schemas\VillageStatForm;

class ManageVillageStats extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = VillageStatResource::class;
    
    // We will create this view next
    protected string $view = 'filament.resources.village-stats.pages.manage-village-stats';

    public $year;
    public $categories = [];
    public $statsData = [];

    public function mount()
    {
        $this->year = date('Y');
        $this->loadData();
    }

    public function updatedYear()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $dbKategori = KategoriStatistik::orderBy('order')->get();
        if ($dbKategori->isNotEmpty()) {
            $this->categories = $dbKategori->map(fn($k) => [
                'slug' => $k->slug, 
                'name' => $k->nama,
                'icon' => $this->getIconForCategory($k->slug)
            ])->toArray();
        } else {
            $this->categories = [
                ['slug' => 'informasi_umum', 'name' => 'Informasi Umum', 'icon' => 'heroicon-o-information-circle'],
                ['slug' => 'penduduk', 'name' => 'Penduduk', 'icon' => 'heroicon-o-users'],
                ['slug' => 'wilayah', 'name' => 'Wilayah', 'icon' => 'heroicon-o-map'],
                ['slug' => 'usia', 'name' => 'Usia', 'icon' => 'heroicon-o-clock'],
                ['slug' => 'pendidikan', 'name' => 'Pendidikan', 'icon' => 'heroicon-o-academic-cap'],
                ['slug' => 'pekerjaan', 'name' => 'Pekerjaan', 'icon' => 'heroicon-o-briefcase'],
                ['slug' => 'agama', 'name' => 'Agama', 'icon' => 'heroicon-o-star'],
            ];
        }

        // Get existing data to show previews
        $this->statsData = VillageStat::where('year', $this->year)
            ->get()
            ->keyBy('category')
            ->toArray();
    }

    protected function getIconForCategory($slug)
    {
        $icons = [
            'informasi_umum' => 'heroicon-o-information-circle',
            'penduduk' => 'heroicon-o-users',
            'wilayah' => 'heroicon-o-map',
            'usia' => 'heroicon-o-clock',
            'pendidikan' => 'heroicon-o-academic-cap',
            'pekerjaan' => 'heroicon-o-briefcase',
            'agama' => 'heroicon-o-star',
            'kewarganegaraan' => 'heroicon-o-globe-alt',
            'cacat' => 'heroicon-o-heart',
            'tenaga_kerja' => 'heroicon-o-user-group',
            'lembaga_ekonomi' => 'heroicon-o-currency-dollar',
        ];
        return $icons[$slug] ?? 'heroicon-o-document-text';
    }

    public function editCategoryAction(): Action
    {
        return Action::make('editCategoryAction')
            ->modalHeading(fn (array $arguments) => 'Kelola Data ' . ucfirst(str_replace('_', ' ', $arguments['category'] ?? '')))
            ->modalWidth('2xl')
            ->fillForm(function (array $arguments) {
                $category = $arguments['category'] ?? null;
                if (!$category) return [];
                
                $record = VillageStat::where('year', $this->year)->where('category', $category)->first();
                return [
                    'category' => $category,
                    'year' => (string) $this->year,
                    'data' => $record ? $record->data : [],
                ];
            })
            ->form(function ($form) {
                // Dynamically use the VillageStatForm schema
                return VillageStatForm::configure($form);
            })
            ->action(function (array $data, array $arguments) {
                $category = $arguments['category'];
                
                VillageStat::updateOrCreate(
                    ['year' => $this->year, 'category' => $category],
                    ['data' => $data['data'] ?? []]
                );
                
                $this->loadData();
                
                \Filament\Notifications\Notification::make()
                    ->title('Data berhasil disimpan')
                    ->success()
                    ->send();
            });
    }
}

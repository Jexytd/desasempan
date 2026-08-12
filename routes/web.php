
text/x-generic web.php ( PHP script, ASCII text, with CRLF line terminators )
<?php

use App\Exports\StatistikExport;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use Maatwebsite\Excel\Facades\Excel;



Route::get('/', function () {
    $villageHead = \App\Models\VillageOfficial::where('position_type', 'head')->where('is_active', true)->first();
    $galleries = \App\Models\Gallery::where('is_active', true)->ordered()->take(8)->get();
    $villageStats = \App\Models\Infographic::query()->latest('id')->first() 
        ?? \App\Models\VillageStat::latest('id')->first();
    $siteSettings = \App\Models\SiteSetting::first();
    $latestNews = \App\Models\Berita::where('status', 'published')->latest('tanggal_publikasi')->take(3)->get();
    return view('welcome', compact('villageHead', 'galleries', 'villageStats', 'siteSettings', 'latestNews'));
})->name('home');

Route::get('/profil-desa', App\Livewire\VillageProfile::class)->name('village.profile');

Route::get('/profil', function () {
    $history = \App\Models\VillageHistory::where('is_active', true)->latest()->first();
    $vision = \App\Models\VillageVision::where('is_active', true)->latest()->first();
    $missions = $vision ? \App\Models\VillageMission::where('village_vision_id', $vision->id)->where('is_active', true)->orderBy('order')->get() : collect();
    $profile = \App\Models\VillageProfile::latest()->first();
    $boundaries = \App\Models\VillageBoundary::where('is_active', true)->latest()->first();
    $officials = \App\Models\VillageOfficial::where('is_active', true)->orderBy('order')->get();
    
    // Group officials for easier display
    $headOfVillage = $officials->where('position_type', 'head')->first();
    $secretary = $officials->where('position_type', 'secretary')->first();
    $staffs = $officials->whereNotIn('position_type', ['head', 'secretary']);

    return view('profil', compact('history', 'vision', 'missions', 'profile', 'boundaries', 'headOfVillage', 'secretary', 'staffs'));
})->name('profil');

Route::get('/infografis', function () {
    $infografis = \App\Models\Infographic::query()->latest('id')->first()
        ?? \App\Models\VillageStat::latest('id')->first();
    $statistikGrouped = \App\Models\StatistikKependudukan::orderBy('order')->get()->groupBy('kategori');
    return view('infografis', compact('infografis', 'statistikGrouped'));
})->name('infografis');

Route::get('/peta-desa', function () {
    return view('peta-desa');
})->name('peta-desa');

Route::get('/berita', function () {
    $berita = \App\Models\Berita::where('status', 'published')
        ->latest('tanggal_publikasi')
        ->get();

    return view('berita', compact('berita'));
})->name('berita');

Route::get('/galeri', function () {
    $galleries = \App\Models\Gallery::where('is_active', true)
        ->ordered()
        ->paginate(9); // 9 items per page

    return view('galeri', compact('galleries'));
})->name('galeri');

Route::get('/berita/{slug}', function ($slug) {
    $berita = \App\Models\Berita::where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    // Increment views count
    $berita->increment('views_count');

    // Get related news (excluding current one)
    $relatedNews = \App\Models\Berita::where('status', 'published')
        ->where('id', '!=', $berita->id)
        ->where('kategori', $berita->kategori)
        ->latest('tanggal_publikasi')
        ->take(3)
        ->get();

    return view('berita-detail', compact('berita', 'relatedNews'));
})->name('berita.detail');

Route::get('/ppid', function () {
    $documents = \App\Models\PublicDocument::where('is_active', true)
        ->latest('published_date')
        ->get();

    return view('ppid', compact('documents'));
})->name('ppid');

Route::get('/publikasi-desa-cantik', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\PublikasiDesaCantik::query()->where('is_active', true);

    if ($search = $request->get('q')) {
        $query->where('judul', 'like', "%{$search}%");
    }

    $publikasis = $query->latest('jadwal_rilis')->paginate(10);

    return view('publikasi-desa-cantik', compact('publikasis'));
})->name('publikasi.desa.cantik');

Route::redirect('/publikasi', '/publikasi-desa-cantik');

Route::get('/statistik-kependudukan', function (\Illuminate\Http\Request $request) {
    $currentTahun = (int) $request->get('tahun', 2026);
    $currentKategori = $request->get('kategori', 'lembaga_ekonomi');

    $availableYears = \App\Models\StatistikKependudukan::select('tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun')
        ->toArray();

    if (empty($availableYears)) {
        $availableYears = [2026, 2025, 2024];
    }

    $items = \App\Models\StatistikKependudukan::where('tahun', $currentTahun)
        ->where('kategori', $currentKategori)
        ->orderBy('order')
        ->orderBy('id')
        ->get();

    // Load categories from DB, fallback to defaults if table is empty
    $dbKategori = \App\Models\KategoriStatistik::orderBy('order')->get();
    if ($dbKategori->isNotEmpty()) {
        $allKategori = $dbKategori->mapWithKeys(fn($k) => [$k->slug => ['label' => $k->nama, 'icon' => 'fa-chart-bar']]);
    } else {
        $allKategori = collect([
            'penduduk' => ['label' => 'Penduduk', 'icon' => 'fa-users'],
            'wilayah' => ['label' => 'Wilayah', 'icon' => 'fa-map-marked-alt'],
            'usia' => ['label' => 'Usia', 'icon' => 'fa-clock'],
            'pendidikan' => ['label' => 'Pendidikan', 'icon' => 'fa-graduation-cap'],
            'pekerjaan' => ['label' => 'Pekerjaan', 'icon' => 'fa-briefcase'],
            'agama' => ['label' => 'Agama', 'icon' => 'fa-mosque'],
            'kewarganegaraan' => ['label' => 'Kewarganegaraan', 'icon' => 'fa-globe'],
            'cacat' => ['label' => 'Cacat Mental & Fisik', 'icon' => 'fa-heart-broken'],
            'tenaga_kerja' => ['label' => 'Tenaga Kerja', 'icon' => 'fa-user-tie'],
            'lembaga_ekonomi' => ['label' => 'Ekonomi', 'icon' => 'fa-coins'],
        ]);
    }

    $kategoriModel = $dbKategori->firstWhere('slug', $currentKategori);
    $kategoriNama = $kategoriModel ? $kategoriModel->nama : ucfirst(str_replace('_', ' ', $currentKategori));

    $pageTitle = "Statistik Berdasarkan {$kategoriNama} di Desa Sempan, {$currentTahun}";
    $kategoriLabel = $kategoriNama;

    $fileExcel = \App\Models\StatistikKependudukanFile::where('tahun', $currentTahun)
        ->where('kategori_slug', $currentKategori)
        ->whereNotNull('file_path')
        ->latest('id')
        ->first();

    if (!$fileExcel) {
        $villageStat = \App\Models\VillageStat::where('year', $currentTahun)
            ->where('category', $currentKategori)
            ->whereNotNull('file_path')
            ->first();
        if ($villageStat) {
            $fileExcel = (object) ['file_path' => $villageStat->file_path];
        }
    }

    return view('statistik-kependudukan', compact('items', 'availableYears', 'currentTahun', 'currentKategori', 'pageTitle', 'kategoriLabel', 'fileExcel', 'allKategori'));
})->name('statistik.kependudukan');

Route::get('/statistik-kependudukan/export/{year}', function ($year) {
    // Cek apakah ada data pada tahun tersebut
    $dataExists = \App\Models\StatistikKependudukan::where('tahun', $year)->exists();

    if (!$dataExists) {
        return redirect()->back()->with('error', 'Tidak ada data untuk diexport pada tahun ' . $year);
    }

    $fileName = "Statistik_Lengkap_Desa_Sempan_{$year}.xlsx";

    return Excel::download(new \App\Exports\StatistikExport((int)$year), $fileName);
})->name('statistik.export');

Route::get('/statistik-kependudukan/export-category/{year}/{category}', function ($year, $category) {
    $dataExists = \App\Models\StatistikKependudukan::where('tahun', $year)
        ->where('kategori', $category)
        ->exists();

    if (!$dataExists) {
        return redirect()->back()->with('error', 'Tidak ada data kategori untuk diexport pada tahun ' . $year);
    }

    $kategoriModel = \App\Models\KategoriStatistik::where('slug', $category)->first();
    $kategoriNama = $kategoriModel ? $kategoriModel->nama : ucfirst(str_replace('_', ' ', $category));

    $fileName = "Statistik_{$kategoriNama}_Desa_Sempan_{$year}.xlsx";

    return Excel::download(new \App\Exports\StatistikKategoriSheet((int)$year, $category, $kategoriNama), $fileName);
})->name('statistik.export.kategori');

Route::get('/statistik-kependudukan/download/{year}/{category}', function ($year, $category) {
    $stat = \App\Models\VillageStat::where('year', $year)
        ->where('category', $category)
        ->whereNotNull('file_path')
        ->first();

    if (!$stat && class_exists(\App\Models\StatistikKependudukanFile::class)) {
        $stat = \App\Models\StatistikKependudukanFile::where('tahun', $year)
            ->where('kategori_slug', $category)
            ->whereNotNull('file_path')
            ->first();
    }

    if ($stat && $stat->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($stat->file_path)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->download($stat->file_path);
    }

    return redirect()->back()->with('error', 'File tidak ditemukan.');
})->name('statistik.download');

Route::redirect('/statistik', '/statistik-kependudukan');

Route::get('/publikasi-desa-cantik/{id}/download', function ($id) {
    $item = \App\Models\PublikasiDesaCantik::findOrFail($id);
    $item->increment('download_count');

    if ($item->file_publikasi && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->file_publikasi)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->download($item->file_publikasi);
    }

    return redirect()->back()->with('error', 'File publikasi tidak ditemukan.');
})->name('publikasi.download');

Route::get('/document/{id}/download', function ($id) {
    $document = \App\Models\PublicDocument::findOrFail($id);
    $document->increment('download_count');
    
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($document->file_path)) {
        return \Illuminate\Support\Facades\Storage::disk('public')->download($document->file_path);
    }
    
    return redirect()->back()->with('error', 'File tidak ditemukan.');
})->name('document.download');

// Redirect dashboard to Filament admin panel
Route::get('dashboard', function () {
    return redirect('/admin');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
    
    // Admin Routes

});
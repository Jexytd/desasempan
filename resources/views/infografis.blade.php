<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Infografis Desa Sempan - Data dan Statistik Desa dalam Bentuk Visual">
    <title>Infografis Desa Sempan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .counter {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Hero Section -->
    <section class="relative h-96 flex items-center justify-center mt-20">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-indigo-900/90"></div>
        <img src="{{ $infografis?->hero_image_url ? (Str::startsWith($infografis?->hero_image_url, ['http://', 'https://']) ? $infografis?->hero_image_url : Storage::url($infografis?->hero_image_url)) : 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1920&q=80' }}" alt="Infografis" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 fade-in" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.8);">{{ $infografis?->hero_title ?? 'Infografis Desa Sempan' }}</h1>
            <p class="text-xl md:text-2xl fade-in" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.7);">{{ $infografis?->hero_subtitle ?? 'Data dan Statistik Desa dalam Bentuk Visual' }}</p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-white py-4 shadow-sm">
        <div class="container mx-auto px-4">
            <nav class="flex items-center text-gray-600 text-sm">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">
                    <i class="fas fa-home mr-2"></i>Beranda
                </a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <span class="text-blue-600 font-semibold">Infografis</span>
            </nav>
        </div>
    </section>

    <!-- Quick Stats Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Statistik Utama</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Data Desa Sempan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                @if(!empty($infografis?->file_path))
                    <div class="mt-4">
                        <a href="{{ Storage::url($infografis->file_path) }}" download target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-lg shadow transition-all">
                            <i class="fas fa-file-excel text-lg"></i>
                            Unduh File Excel Data Statistik
                        </a>
                    </div>
                @endif
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-users text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $infografis?->population_total ?? 5420 }}">0</div>
                    <div class="text-lg">Jumlah Penduduk</div>
                    <div class="mt-4 text-sm opacity-90">
                        <i class="fas fa-male mr-1"></i> {{ number_format($infografis?->male_total ?? 2750) }} Laki-laki
                        <br>
                        <i class="fas fa-female mr-1"></i> {{ number_format($infografis?->female_total ?? 2670) }} Perempuan
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-home text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $infografis?->households_total ?? 1250 }}">0</div>
                    <div class="text-lg">Kepala Keluarga</div>
                    <div class="mt-4 text-sm opacity-90">
                        Rata-rata {{ $infografis?->avg_people_per_household ?? 4.3 }} jiwa/KK
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-map-marked-alt text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $infografis?->area_total ?? 850 }}">0</div>
                    <div class="text-lg">Luas Wilayah (Ha)</div>
                    <div class="mt-4 text-sm opacity-90">
                        {{ $infografis?->area_sawah ?? 450 }} Ha Sawah<br>
                        {{ $infografis?->area_lainnya ?? 400 }} Ha Lainnya
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-building text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $infografis?->dusun_total ?? 8 }}">0</div>
                    <div class="text-lg">Jumlah Dusun</div>
                    <div class="mt-4 text-sm opacity-90">
                        {{ $infografis?->rw_total ?? 15 }} RW • {{ $infografis?->rt_total ?? 45 }} RT
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Charts Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Visualisasi Data</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Grafik Statistik Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <!-- Pie Chart - Penduduk Berdasarkan Jenis Kelamin -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
                        Penduduk Berdasarkan Jenis Kelamin
                    </h3>
                    <canvas id="genderChart"></canvas>
                </div>
                
                <!-- Doughnut Chart - Penduduk Berdasarkan Usia -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        <i class="fas fa-chart-pie text-green-600 mr-2"></i>
                        Penduduk Berdasarkan Kelompok Usia
                    </h3>
                    <canvas id="ageChart"></canvas>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Bar Chart - Pendidikan -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        <i class="fas fa-chart-bar text-purple-600 mr-2"></i>
                        Tingkat Pendidikan
                    </h3>
                    <canvas id="educationChart"></canvas>
                </div>
                
                <!-- Bar Chart - Pekerjaan -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        <i class="fas fa-chart-bar text-orange-600 mr-2"></i>
                        Mata Pencaharian
                    </h3>
                    <canvas id="occupationChart"></canvas>
                </div>
            </div>
        </div>
    </section>

    <!-- Demografi Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Demografi</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Data Kependudukan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Agama -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-mosque text-blue-600 mr-3"></i>
                        Agama
                    </h3>
                    <div class="space-y-4">
                        @if(isset($statistikGrouped['agama']) && $statistikGrouped['agama']->count() > 0)
                            @foreach($statistikGrouped['agama'] as $item)
                                <div class="flex justify-between items-center {{ !$loop->last ? 'border-b border-gray-300 pb-3' : '' }}">
                                    <span class="text-gray-700">{{ $item->label }}</span>
                                    <span class="font-bold text-gray-800">{{ number_format($item->jumlah_total) }}</span>
                                </div>
                            @endforeach
                        @else
                            <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                                <span class="text-gray-700">Islam</span>
                                <span class="font-bold text-gray-800">{{ number_format($infografis?->religion_islam ?? 4850) }}</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                                <span class="text-gray-700">Kristen</span>
                                <span class="font-bold text-gray-800">{{ number_format($infografis?->religion_kristen ?? 320) }}</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                                <span class="text-gray-700">Katolik</span>
                                <span class="font-bold text-gray-800">{{ number_format($infografis?->religion_katolik ?? 150) }}</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                                <span class="text-gray-700">Hindu</span>
                                <span class="font-bold text-gray-800">{{ number_format($infografis?->religion_hindu ?? 70) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700">Buddha</span>
                                <span class="font-bold text-gray-800">{{ number_format($infografis?->religion_buddha ?? 30) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Status Perkawinan -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-ring text-purple-600 mr-3"></i>
                        Status Perkawinan
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">Belum Kawin</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->status_belum_kawin ?? 1850 }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">Kawin</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->status_kawin ?? 3200 }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">Cerai Hidup</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->status_cerai_hidup ?? 220 }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Cerai Mati</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->status_cerai_mati ?? 150 }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Golongan Darah -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-tint text-red-600 mr-3"></i>
                        Golongan Darah
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">A</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->blood_a ?? 1450 }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">B</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->blood_b ?? 1620 }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">AB</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->blood_ab ?? 680 }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-300 pb-3">
                            <span class="text-gray-700">O</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->blood_o ?? 1520 }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Tidak Tahu</span>
                            <span class="font-bold text-gray-800">{{ $infografis?->blood_unknown ?? 150 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Infrastruktur</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Fasilitas Umum</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-school text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_school ?? 5 }}</div>
                    <div class="text-gray-600">Sekolah</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hospital text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_puskesmas ?? 3 }}</div>
                    <div class="text-gray-600">Puskesmas</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mosque text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_masjid ?? 12 }}</div>
                    <div class="text-gray-600">Masjid</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-store text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_toko ?? 45 }}</div>
                    <div class="text-gray-600">Toko/Warung</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-futbol text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_lapangan ?? 6 }}</div>
                    <div class="text-gray-600">Lapangan</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_perpustakaan ?? 2 }}</div>
                    <div class="text-gray-600">Perpustakaan</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shopping-cart text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_pasar ?? 1 }}</div>
                    <div class="text-gray-600">Pasar</div>
                </div>
                
                <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-2xl text-white"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-1">{{ $infografis?->fac_balai_desa ?? 1 }}</div>
                    <div class="text-gray-600">Balai Desa</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    @php
        $usiaLabels = (isset($statistikGrouped['usia']) && $statistikGrouped['usia']->count() > 0)
            ? $statistikGrouped['usia']->pluck('label')->toArray()
            : ['< 7 Tahun', '7-18 Tahun', '19-55 Tahun', '≥56 Tahun'];
        $usiaData = (isset($statistikGrouped['usia']) && $statistikGrouped['usia']->count() > 0)
            ? $statistikGrouped['usia']->pluck('jumlah_total')->toArray()
            : [($infografis?->age_under_7 ?? 294), ($infografis?->age_7_18 ?? 802), ($infografis?->age_19_55 ?? 2287), ($infografis?->age_56_plus ?? 490)];

        $pendidikanLabels = (isset($statistikGrouped['pendidikan']) && $statistikGrouped['pendidikan']->count() > 0)
            ? $statistikGrouped['pendidikan']->pluck('label')->toArray()
            : ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2/S3'];
        $pendidikanData = (isset($statistikGrouped['pendidikan']) && $statistikGrouped['pendidikan']->count() > 0)
            ? $statistikGrouped['pendidikan']->pluck('jumlah_total')->toArray()
            : [($infografis?->edu_sd ?? 1850), ($infografis?->edu_smp ?? 1420), ($infografis?->edu_sma ?? 1350), ($infografis?->edu_d3 ?? 320), ($infografis?->edu_s1 ?? 420), ($infografis?->edu_s2_s3 ?? 60)];

        $pekerjaanLabels = (isset($statistikGrouped['pekerjaan']) && $statistikGrouped['pekerjaan']->count() > 0)
            ? $statistikGrouped['pekerjaan']->pluck('label')->toArray()
            : ['Petani', 'Wiraswasta', 'PNS', 'Buruh', 'Lainnya'];
        $pekerjaanData = (isset($statistikGrouped['pekerjaan']) && $statistikGrouped['pekerjaan']->count() > 0)
            ? $statistikGrouped['pekerjaan']->pluck('jumlah_total')->toArray()
            : [($infografis?->occ_petani ?? 2150), ($infografis?->occ_wiraswasta ?? 980), ($infografis?->occ_pns ?? 420), ($infografis?->occ_buruh ?? 850), ($infografis?->occ_lainnya ?? 1020)];
    @endphp

    <!-- JavaScript -->
    <script>
        // Counter animation
        const animateCounter = (element) => {
            const target = parseInt(element.getAttribute('data-target'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    element.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target;
                }
            };
            updateCounter();
        };

        // Trigger counter animation on scroll
        let statsAnimated = false;
        window.addEventListener('scroll', () => {
            if (!statsAnimated) {
                const counters = document.querySelectorAll('.counter');
                const firstCounter = counters[0];
                const rect = firstCounter.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    counters.forEach(animateCounter);
                    statsAnimated = true;
                }
            }
        });

        // Gender Chart
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        new Chart(genderCtx, {
            type: 'pie',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [{{ $infografis?->male_total ?? 2750 }}, {{ $infografis?->female_total ?? 2670 }}],
                    backgroundColor: ['#3B82F6', '#EC4899'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: { size: 14 }
                        }
                    }
                }
            }
        });

        // Age Chart
        const ageCtx = document.getElementById('ageChart').getContext('2d');
        new Chart(ageCtx, {
            type: 'doughnut',
            data: {
                labels: @json($usiaLabels),
                datasets: [{
                    data: @json($usiaData),
                    backgroundColor: ['#10B981', '#F59E0B', '#EF4444', '#3B82F6', '#8B5CF6'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: { size: 14 }
                        }
                    }
                }
            }
        });

        // Education Chart
        const educationCtx = document.getElementById('educationChart').getContext('2d');
        new Chart(educationCtx, {
            type: 'bar',
            data: {
                labels: @json($pendidikanLabels),
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: @json($pendidikanData),
                    backgroundColor: '#8B5CF6',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 12 }
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 12 }
                        }
                    }
                }
            }
        });

        // Occupation Chart
        const occupationCtx = document.getElementById('occupationChart').getContext('2d');
        new Chart(occupationCtx, {
            type: 'bar',
            data: {
                labels: @json($pekerjaanLabels),
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: @json($pekerjaanData),
                    backgroundColor: '#F97316',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 12 }
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 12 }
                        }
                    }
                }
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>

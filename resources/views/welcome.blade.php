<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Profil Desa - Informasi lengkap tentang desa kami">
    <title>Profil Desa - Selamat Datang</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center" id="beranda">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-purple-900/90"></div>
        <img src="{{ asset('image/1-Kawasan-Pulau-Bangka-yang-22terluka22-akibat-eksploitasi-tambang-timah.jpg') }}" alt="Desa Background" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.8), 0 0 25px rgba(0,0,0,0.5);">Selamat Datang di Desa Sempan</h1>
            <p class="text-xl md:text-2xl mb-8" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.7), 0 0 15px rgba(0,0,0,0.4);">Desa yang Maju, Mandiri, dan Sejahtera</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('profil') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-semibold transition transform hover:scale-105">
                    <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                </a>
                <a href="#kontak" class="bg-transparent border-2 border-white hover:bg-white hover:text-blue-900 text-white px-8 py-4 rounded-full font-semibold transition transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Stats Section -->
    <section class="py-20 bg-white" id="statistik">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Statistik Utama</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Data Desa Sempan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1: Jumlah Penduduk -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-users text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $villageStats?->population_total ?? 5420 }}">{{ number_format($villageStats?->population_total ?? 5420) }}</div>
                    <div class="text-lg font-medium">Jumlah Penduduk</div>
                    <div class="mt-4 text-sm opacity-90 border-t border-white/20 pt-3">
                        <i class="fas fa-male mr-1"></i> {{ number_format($villageStats?->male_total ?? 2750) }} Laki-laki
                        <br>
                        <i class="fas fa-female mr-1"></i> {{ number_format($villageStats?->female_total ?? 2670) }} Perempuan
                    </div>
                </div>
                
                <!-- Card 2: Kepala Keluarga -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-home text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $villageStats?->households_total ?? 1250 }}">{{ number_format($villageStats?->households_total ?? 1250) }}</div>
                    <div class="text-lg font-medium">Kepala Keluarga</div>
                    <div class="mt-4 text-sm opacity-90 border-t border-white/20 pt-3">
                        Rata-rata {{ $villageStats?->avg_people_per_household ?? 4.3 }} jiwa/KK
                    </div>
                </div>
                
                <!-- Card 3: Luas Wilayah -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-map-marked-alt text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $villageStats?->area_total ?? 850 }}">{{ number_format($villageStats?->area_total ?? 850) }}</div>
                    <div class="text-lg font-medium">Luas Wilayah (Ha)</div>
                    <div class="mt-4 text-sm opacity-90 border-t border-white/20 pt-3">
                        {{ number_format($villageStats?->area_sawah ?? 320) }} Ha Sawah<br>
                        {{ number_format($villageStats?->area_lainnya ?? 530) }} Ha Lainnya
                    </div>
                </div>
                
                <!-- Card 4: Jumlah Dusun -->
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-building text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2 counter" data-target="{{ $villageStats?->dusun_total ?? 6 }}">{{ $villageStats?->dusun_total ?? 6 }}</div>
                    <div class="text-lg font-medium">Jumlah Dusun</div>
                    <div class="mt-4 text-sm opacity-90 border-t border-white/20 pt-3">
                        {{ $villageStats?->rw_total ?? 12 }} RW • {{ $villageStats?->rt_total ?? 24 }} RT
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('infografis') }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition bg-blue-50 px-6 py-3 rounded-full hover:bg-blue-100">
                    Lihat Infografis & Data Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Village Head Profile Section -->
    <section class="py-20 bg-gray-50" id="profil">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Kepala Desa</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800">Sambutan Kepala Desa</h2>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <img src="{{ $villageHead && $villageHead->photo ? Storage::url($villageHead->photo) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80' }}" alt="Kepala Desa" class="rounded-3xl shadow-2xl w-full">
                    <div class="absolute -bottom-6 -right-6 bg-blue-600 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg">
                        Kepala Desa
                    </div>
                </div>
                
                <div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">{{ $villageHead ? $villageHead->name : 'Bapak H. Ahmad Suryanto, S.Sos' }}</h3>
                    @if($villageHead && $villageHead->description)
                        <div class="text-gray-600 mb-4 prose max-w-none">
                            {!! nl2br(e($villageHead->description)) !!}
                        </div>
                    @else
                        <p class="text-gray-600 mb-4">Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                        <p class="text-gray-600 mb-4">Puji syukur kita panjatkan kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website resmi Desa Sempan.</p>
                        
                        <blockquote class="border-l-4 border-blue-600 pl-6 py-4 my-6 bg-blue-50 rounded-r-xl italic text-gray-700">
                            "Bersama-sama kita membangun desa yang lebih maju, mandiri, dan sejahtera. Mari kita wujudkan visi desa kita melalui gotong royong dan partisipasi aktif seluruh masyarakat."
                        </blockquote>
                        
                        <p class="text-gray-600 mb-4">Website ini kami hadirkan sebagai media informasi dan komunikasi antara pemerintah desa dengan masyarakat.</p>
                        <p class="text-gray-600 font-semibold">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-20 bg-white" id="berita">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Berita & Kegiatan</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Aktivitas Terkini Desa</h2>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($latestNews as $news)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
                        <a href="{{ route('berita.detail', $news->slug) }}" class="block">
                            <div class="relative overflow-hidden">
                                <img src="{{ $news->gambar ? Storage::url($news->gambar) : 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&q=80' }}" alt="{{ $news->judul }}" class="w-full h-48 object-cover transform group-hover:scale-110 transition duration-500">
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full shadow-md">
                                        {{ $news->kategori }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h4 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-blue-600 transition">{{ $news->judul }}</h4>
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit(strip_tags($news->konten), 100) }}</p>
                                <div class="flex justify-between items-center text-sm text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i>{{ $news->tanggal_publikasi->translatedFormat('d M Y') }}</span>
                                    <span class="text-blue-600 font-medium">Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i></span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-10">
                        <p class="text-gray-500">Belum ada berita terbaru.</p>
                    </div>
                @endforelse
            </div>
                        <div class="text-center mt-12">
                <a href="{{ route('berita') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-images mr-2"></i> Lihat Semua Berita
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-20 bg-white" id="galeri">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Galeri Foto</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Dokumentasi Kegiatan Desa</h2>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse($galleries as $gallery)
                    <div class="relative overflow-hidden rounded-xl group cursor-pointer">
                        <img src="{{ Str::startsWith($gallery->image_url, ['http://', 'https://']) ? $gallery->image_url : Storage::url($gallery->image_url) }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                            <div>
                                <p class="text-white font-semibold">{{ $gallery->title }}</p>
                                @if($gallery->category)
                                    <p class="text-gray-300 text-sm">{{ $gallery->category }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 md:col-span-3 lg:col-span-4 text-center py-10">
                        <p class="text-gray-500">Belum ada galeri foto.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('galeri') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-images mr-2"></i> Lihat Semua Galeri
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-50" id="kontak">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Hubungi Kami</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Informasi Kontak</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-map-marker-alt text-5xl text-blue-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Alamat</h4>
                    <p class="text-gray-600">{{ $siteSettings ? $siteSettings->address : 'Jl. Raya Desa Sempan No. 123, Kecamatan Sempan, Kabupaten Sempan, 12345' }}</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-phone text-5xl text-green-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Telepon</h4>
                    <p class="text-gray-600">{{ $siteSettings ? $siteSettings->phone : '(0123) 456-7890' }}</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-envelope text-5xl text-purple-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Email</h4>
                    <p class="text-gray-600">{{ $siteSettings ? $siteSettings->email : 'info@desasempan.id' }}</p>
                </div>
            </div>
            
            <div class="rounded-2xl overflow-hidden shadow-2xl">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63799.936759306336!2d105.96988964523447!3d-1.9549639949692261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22ef04761ba701%3A0x3a94d9da0a58519e!2sSempan%2C%20Kec.%20Pemali%2C%20Kabupaten%20Bangka%2C%20Kepulauan%20Bangka%20Belitung!5e0!3m2!1sid!2sid!4v1764730462236!5m2!1sid!2sid" width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    <!-- JavaScript -->
    <script>
        // Counter animation
        const animateCounter = (element) => {
            const target = parseInt(element.getAttribute('data-target'));
            if (isNaN(target) || target <= 0) return;
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    element.textContent = Math.floor(current).toLocaleString('id-ID');
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target.toLocaleString('id-ID');
                }
            };
            updateCounter();
        };

        // Trigger counter animation
        let statsAnimated = false;
        const checkAndAnimateStats = () => {
            if (!statsAnimated) {
                const statsSection = document.getElementById('statistik');
                if (statsSection) {
                    const rect = statsSection.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        document.querySelectorAll('[data-target]').forEach(animateCounter);
                        statsAnimated = true;
                    }
                }
            }
        };

        window.addEventListener('scroll', checkAndAnimateStats);
        document.addEventListener('DOMContentLoaded', checkAndAnimateStats);
        setTimeout(checkAndAnimateStats, 300);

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

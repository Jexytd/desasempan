<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Berita Terkini Desa Sempan - Informasi dan kabar terbaru dari Desa Sempan">
    <title>Berita Desa Sempan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .news-card {
            transition: all 0.3s ease;
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .category-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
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
        <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=1920&q=80" alt="Berita Desa" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 fade-in">Berita Desa Sempan</h1>
            <p class="text-xl md:text-2xl fade-in">Informasi dan Kabar Terkini</p>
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
                <span class="text-blue-600 font-semibold">Berita</span>
            </nav>
        </div>
    </section>

    <!-- Filter Categories -->
    <section class="py-8 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center gap-3">
                <button class="px-6 py-2 bg-blue-600 text-white rounded-full font-semibold hover:bg-blue-700 transition">
                    Semua Berita
                </button>
                <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-semibold hover:bg-gray-300 transition">
                    Pembangunan
                </button>
                <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-semibold hover:bg-gray-300 transition">
                    Kegiatan
                </button>
                <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-semibold hover:bg-gray-300 transition">
                    Pengumuman
                </button>
                <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-full font-semibold hover:bg-gray-300 transition">
                    Sosial
                </button>
            </div>
        </div>
    </section>

    <!-- Featured News -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Berita Utama</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Sorotan Berita</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="max-w-6xl mx-auto">
                @if($berita->count() > 0)
                    @php $mainNews = $berita->first(); @endphp
                    <!-- Main Featured News -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-2xl mb-8 news-card group">
                        <div class="grid md:grid-cols-2 gap-0">
                            <a href="{{ route('berita.detail', $mainNews->slug) }}" class="block relative h-80 md:h-auto overflow-hidden">
                                <img src="{{ $mainNews->gambar ? Storage::url($mainNews->gambar) : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80' }}" alt="{{ $mainNews->judul }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4">
                                    <span class="category-badge bg-red-600 text-white">{{ $mainNews->kategori }}</span>
                                </div>
                            </a>
                            <div class="p-8 md:p-10 flex flex-col justify-center">
                                <div class="flex items-center text-gray-500 text-sm mb-4">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    <span>{{ \Carbon\Carbon::parse($mainNews->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                                    <span class="mx-3">•</span>
                                    <i class="fas fa-user mr-2"></i>
                                    <span>{{ $mainNews->penulis }}</span>
                                </div>
                                <a href="{{ route('berita.detail', $mainNews->slug) }}" class="block">
                                    <h3 class="text-3xl font-bold text-gray-800 mb-4 hover:text-blue-600 transition cursor-pointer">
                                        {{ $mainNews->judul }}
                                    </h3>
                                </a>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    {{ Str::limit(strip_tags($mainNews->konten), 150) }}
                                </p>
                                <a href="{{ route('berita.detail', $mainNews->slug) }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition">
                                    Baca Selengkapnya
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Featured News -->
                    <div class="grid md:grid-cols-2 gap-8">
                        @foreach($berita->slice(1, 2) as $news)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg news-card group">
                            <a href="{{ route('berita.detail', $news->slug) }}" class="block relative h-56 overflow-hidden">
                                <img src="{{ $news->gambar ? Storage::url($news->gambar) : 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&q=80' }}" alt="{{ $news->judul }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4">
                                    <span class="category-badge bg-green-600 text-white">{{ $news->kategori }}</span>
                                </div>
                            </a>
                            <div class="p-6">
                                <div class="flex items-center text-gray-500 text-sm mb-3">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    <span>{{ \Carbon\Carbon::parse($news->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                                </div>
                                <a href="{{ route('berita.detail', $news->slug) }}" class="block">
                                    <h4 class="text-xl font-bold text-gray-800 mb-3 hover:text-blue-600 transition cursor-pointer">
                                        {{ $news->judul }}
                                    </h4>
                                </a>
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ Str::limit(strip_tags($news->konten), 100) }}
                                </p>
                                <a href="{{ route('berita.detail', $news->slug) }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition text-sm">
                                    Baca Selengkapnya
                                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <p class="text-gray-500">Belum ada berita terkini.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Latest News Grid -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Berita Terbaru</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Kabar Terkini</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                @foreach($berita->slice(3) as $news)
                <!-- News Card -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg news-card border border-gray-100 group">
                    <a href="{{ route('berita.detail', $news->slug) }}" class="block">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $news->gambar ? Storage::url($news->gambar) : 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80' }}" alt="{{ $news->judul }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="category-badge bg-blue-600 text-white">{{ $news->kategori }}</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-xs mb-3">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span>{{ \Carbon\Carbon::parse($news->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800 mb-3 hover:text-blue-600 transition cursor-pointer line-clamp-2">
                                {{ $news->judul }}
                            </h4>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ Str::limit(strip_tags($news->konten), 100) }}
                            </p>
                            <div class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition text-sm">
                                Selengkapnya
                                <i class="fas fa-arrow-right ml-2 text-xs"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav class="flex items-center space-x-2">
                    <button class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold">1</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">2</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">3</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">4</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </nav>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-indigo-600">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center text-white">
                <i class="fas fa-envelope-open-text text-5xl mb-6"></i>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Berlangganan Newsletter</h2>
                <p class="text-lg mb-8 text-blue-100">
                    Dapatkan berita dan informasi terbaru dari Desa Sempan langsung ke email Anda
                </p>
                <form class="flex flex-col md:flex-row gap-4 max-w-xl mx-auto">
                    <input 
                        type="email" 
                        placeholder="Masukkan email Anda" 
                        class="flex-1 px-6 py-4 rounded-full text-gray-800 focus:outline-none focus:ring-4 focus:ring-blue-300"
                        required
                    >
                    <button 
                        type="submit" 
                        class="px-8 py-4 bg-white text-blue-600 rounded-full font-bold hover:bg-gray-100 transition shadow-lg"
                    >
                        Berlangganan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    <!-- JavaScript -->
    <script>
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

        // Scroll to top on page load
        window.scrollTo(0, 0);

        // Category filter functionality
        const categoryButtons = document.querySelectorAll('section button');
        categoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                categoryButtons.forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                });
                this.classList.remove('bg-gray-200', 'text-gray-700');
                this.classList.add('bg-blue-600', 'text-white');
            });
        });
    </script>
</body>
</html>

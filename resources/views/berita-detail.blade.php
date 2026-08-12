<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit(strip_tags($berita->konten), 160) }}">
    <title>{{ $berita->judul }} - Desa Sempan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .prose p { margin-bottom: 1.5rem; line-height: 1.8; }
        .prose h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #1f2937; }
        .prose h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; color: #1f2937; }
        .prose ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.5rem; }
        .prose ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.5rem; }
        .prose blockquote { border-left: 4px solid #3b82f6; padding-left: 1rem; font-style: italic; color: #4b5563; margin-bottom: 1.5rem; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Breadcrumb -->
    <section class="bg-white py-4 shadow-sm mt-20">
        <div class="container mx-auto px-4">
            <nav class="flex items-center text-gray-600 text-sm flex-wrap">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">
                    <i class="fas fa-home mr-2"></i>Beranda
                </a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <a href="{{ route('berita') }}" class="hover:text-blue-600 transition">
                    Berita
                </a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <span class="text-blue-600 font-semibold truncate max-w-xs">{{ $berita->judul }}</span>
            </nav>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Article Content -->
                <div class="lg:col-span-2">
                    <article class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <!-- Featured Image -->
                        <div class="relative h-[400px] w-full">
                            <img src="{{ $berita->gambar ? Storage::url($berita->gambar) : 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1200&q=80' }}" 
                                 alt="{{ $berita->judul }}" 
                                 class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full shadow-md">
                                    {{ $berita->kategori }}
                                </span>
                            </div>
                        </div>

                        <!-- Content Body -->
                        <div class="p-8 md:p-12">
                            <!-- Meta Data -->
                            <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                                <div class="flex items-center">
                                    <i class="fas fa-user-circle text-blue-600 text-lg mr-2"></i>
                                    <span>{{ $berita->penulis }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-blue-600 text-lg mr-2"></i>
                                    <span>{{ $berita->tanggal_publikasi->translatedFormat('d F Y') }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-eye text-blue-600 text-lg mr-2"></i>
                                    <span>{{ $berita->views_count }} x dilihat</span>
                                </div>
                            </div>

                            <!-- Title -->
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8 leading-tight">
                                {{ $berita->judul }}
                            </h1>

                            <!-- Text Content -->
                            <div class="prose max-w-none text-gray-700 text-lg">
                                {!! nl2br(e($berita->konten)) !!}
                            </div>
                            
                            <!-- Share Buttons -->
                            <div class="mt-12 pt-8 border-t border-gray-100">
                                <p class="text-gray-600 font-semibold mb-4">Bagikan berita ini:</p>
                                <div class="flex gap-3">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition" title="Bagikan ke Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    @php
                                        $igVal = !empty($siteSetting->instagram_url) ? $siteSetting->instagram_url : 'https://instagram.com';
                                        $igUrl = str_starts_with($igVal, 'http') ? $igVal : 'https://' . $igVal;
                                    @endphp
                                    <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600 text-white flex items-center justify-center hover:opacity-90 transition" title="Kunjungi Instagram">
                                        <i class="fab fa-instagram text-lg"></i>
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition" title="Bagikan ke WhatsApp">
                                        <i class="fab fa-whatsapp text-xl"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Related News Widget -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b-2 border-blue-600 inline-block">
                            Berita Terkait
                        </h3>
                        
                        <div class="space-y-6">
                            @forelse($relatedNews as $item)
                                <a href="{{ route('berita.detail', $item->slug) }}" class="group flex gap-4 items-start">
                                    <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden">
                                        <img src="{{ $item->gambar ? Storage::url($item->gambar) : 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=200&q=80' }}" 
                                             alt="{{ $item->judul }}" 
                                             class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                    </div>
                                    <div>
                                        <h4 class="text-gray-800 font-semibold line-clamp-2 group-hover:text-blue-600 transition leading-snug mb-2">
                                            {{ $item->judul }}
                                        </h4>
                                        <span class="text-xs text-gray-500">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $item->tanggal_publikasi->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-500 text-sm">Tidak ada berita terkait saat ini.</p>
                            @endforelse
                        </div>

                        <div class="mt-8 pt-6 border-t">
                            <a href="{{ route('berita') }}" class="block w-full py-3 bg-gray-100 text-gray-700 font-semibold text-center rounded-xl hover:bg-gray-200 transition">
                                Lihat Semua Berita
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    <script>
        // Simple script to handle mobile menu toggling if needed, though likely handled in components.navigation
    </script>
</body>
</html>
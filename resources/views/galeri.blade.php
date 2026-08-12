<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Galeri Foto Kegiatan Desa Sempan">
    <title>Galeri Foto - Desa Sempan</title>
    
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
    <section class="relative bg-blue-900 text-white py-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1558522195-e12012097dc8?w=1600&q=80" alt="Background" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-t from-blue-900 via-transparent to-transparent"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Galeri Desa</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">Dokumentasi kegiatan dan momen-momen penting di Desa Sempan</p>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            
            @if($galleries->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($galleries as $gallery)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group cursor-pointer">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ Str::startsWith($gallery->image_url, ['http://', 'https://']) ? $gallery->image_url : Storage::url($gallery->image_url) }}" 
                                 alt="{{ $gallery->title }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <i class="fas fa-search-plus text-white text-3xl"></i>
                            </div>
                            @if($gallery->category)
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full shadow-md">
                                    {{ $gallery->category }}
                                </span>
                            </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition">{{ $gallery->title }}</h3>
                            @if($gallery->description)
                            <p class="text-gray-600 text-sm line-clamp-2">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <div class="text-gray-300 mb-4">
                        <i class="fas fa-images text-6xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-600 mb-2">Belum ada foto</h3>
                    <p class="text-gray-500">Galeri foto desa belum tersedia saat ini.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    <!-- Lightbox Script (Optional) -->
    <script>
        // Simple script to handle mobile menu toggling if needed
    </script>
</body>
</html>
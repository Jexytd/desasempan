<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil Desa Sempan - Informasi lengkap tentang sejarah, visi misi, dan struktur organisasi desa">
    <title>Profil Desa Sempan</title>
    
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Hero Section -->
    <section class="relative h-96 flex items-center justify-center mt-20">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-purple-900/90"></div>
        <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1920&q=80" alt="Profil Desa" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-black px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 fade-in">Profil Desa Sempan</h1>
            <p class="text-xl md:text-2xl fade-in">Mengenal Lebih Dekat Desa Kami</p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-white py-4 shadow-sm">
        <div class="container mx-auto px-4">
            <nav class="flex items-center text-gray-600 text-sm">
                <a href="/" class="hover:text-blue-600 transition">
                    <i class="fas fa-home mr-2"></i>Beranda
                </a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <span class="text-blue-600 font-semibold">Profil Desa</span>
            </nav>
        </div>
    </section>

    <!-- Sejarah Desa Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <p class="text-blue-600 font-semibold mb-2">Sejarah</p>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Sejarah {{ $profile->village_name ?? 'Desa Sempan' }}</h2>
                    <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
                </div>
                
                <div class="prose prose-lg max-w-none text-gray-600 mb-6 leading-relaxed text-justify">
                    {!! $history->content ?? '<p class="text-center italic">Sejarah desa belum ditambahkan.</p>' !!}
                </div>

                @if(isset($history->quote) && $history->quote)
                <div class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded-r-lg italic text-gray-700 mt-8">
                    "{{ $history->quote }}"
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Visi & Misi</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Visi dan Misi Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                <!-- Visi -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-3xl p-8 text-white shadow-2xl transform hover:scale-105 transition duration-300">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-eye text-3xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold">Visi</h3>
                    </div>
                    <p class="text-lg leading-relaxed">
                        "{{ $vision->vision ?? 'Visi desa belum ditambahkan.' }}"
                    </p>
                </div>
                
                <!-- Misi -->
                <div class="bg-white rounded-3xl p-8 shadow-2xl">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-bullseye text-3xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800">Misi</h3>
                    </div>
                    <ul class="space-y-4">
                        @forelse($missions as $mission)
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-600 mt-1 mr-3 flex-shrink-0"></i>
                            <span class="text-gray-700">{{ $mission->mission }}</span>
                        </li>
                        @empty
                        <li class="text-gray-500 italic">Misi desa belum ditambahkan.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Data Desa Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Data Desa</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Informasi Umum Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                        Identitas Desa
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Nama Desa</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->village_name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Kecamatan</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->district ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Kabupaten</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->regency ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Provinsi</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->province ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Kode Pos</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->postal_code ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-map-marked-alt text-blue-600 mr-3"></i>
                        Geografis
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Luas Wilayah</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->area_size ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Jumlah Dusun</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->num_hamlets ?? '-' }} Dusun</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Jumlah RW</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->num_rw ?? '-' }} RW</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Jumlah RT</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->num_rt ?? '-' }} RT</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-300 pb-3">
                            <span class="text-gray-600 font-medium">Ketinggian</span>
                            <span class="text-gray-800 font-semibold">{{ $profile->altitude ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Batas Wilayah Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Wilayah</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Batas Wilayah Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-arrow-up text-3xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Sebelah Utara</h4>
                    <p class="text-gray-600">{{ $boundaries->north ?? '-' }}</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-arrow-right text-3xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Sebelah Timur</h4>
                    <p class="text-gray-600">{{ $boundaries->east ?? '-' }}</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-arrow-down text-3xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Sebelah Selatan</h4>
                    <p class="text-gray-600">{{ $boundaries->south ?? '-' }}</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-arrow-left text-3xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Sebelah Barat</h4>
                    <p class="text-gray-600">{{ $boundaries->west ?? '-' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Organisasi</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Struktur Pemerintahan Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <!-- Kepala Desa -->
            @if(isset($headOfVillage) && $headOfVillage)
            <div class="max-w-md mx-auto mb-12">
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-3xl p-8 text-white text-center shadow-2xl">
                    <div class="w-32 h-32 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden">
                        @if($headOfVillage->photo)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($headOfVillage->photo) }}" alt="{{ $headOfVillage->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user-tie text-5xl"></i>
                        @endif
                    </div>
                    <h3 class="text-2xl font-bold mb-2">{{ $headOfVillage->name }}</h3>
                    <p class="text-blue-100 text-lg">{{ $headOfVillage->position }}</p>
                    @if($headOfVillage->description)
                        <p class="text-blue-200 text-sm mt-2">{{ $headOfVillage->description }}</p>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Perangkat Desa -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @if(isset($secretary) && $secretary)
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 border-2 border-gray-100">
                    <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden">
                        @if($secretary->photo)
                             <img src="{{ \Illuminate\Support\Facades\Storage::url($secretary->photo) }}" alt="{{ $secretary->name }}" class="w-full h-full object-cover">
                        @else
                             <i class="fas fa-user-shield text-3xl text-white"></i>
                        @endif
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $secretary->name }}</h4>
                    <p class="text-blue-600 font-semibold mb-1">{{ $secretary->position }}</p>
                    <p class="text-gray-500 text-sm">{{ $secretary->description }}</p>
                </div>
                @endif

                @forelse($staffs as $staff)
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 border-2 border-gray-100">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden">
                        @if($staff->photo)
                             <img src="{{ \Illuminate\Support\Facades\Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                        @else
                             <i class="fas fa-user text-3xl text-white"></i>
                        @endif
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $staff->name }}</h4>
                    <p class="text-blue-600 font-semibold mb-1">{{ $staff->position }}</p>
                    <p class="text-gray-500 text-sm">{{ $staff->description }}</p>
                </div>
                @empty
                    @if(!isset($headOfVillage) && !isset($secretary))
                        <div class="col-span-full text-center text-gray-500 italic">
                            Data struktur organisasi belum ditambahkan.
                        </div>
                    @endif
                @endforelse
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
    </script>
</body>
</html>

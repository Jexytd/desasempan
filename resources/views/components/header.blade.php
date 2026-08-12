<!-- Header / Navigation -->
<header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm shadow-md transition-all duration-300" id="header">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 text-2xl font-bold text-blue-600">
                @if($siteSetting->site_logo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($siteSetting->site_logo) }}" alt="{{ $siteSetting->site_name }}" class="h-10 w-auto">
                @else
                    <i class="fas fa-landmark"></i>
                @endif
                <span>{{ $siteSetting->site_name ?? 'Desa Sempan' }}</span>
            </a>
            
            <nav class="hidden md:block">
                <ul class="flex space-x-8">
                    <li><a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="text-gray-700 hover:text-blue-600 transition">Profil</a></li>
                    <li class="relative group flex items-center">
                        <button class="flex items-center text-gray-700 hover:text-blue-600 transition focus:outline-none">
                            <span>Data & Statistik</span>
                            <i class="fas fa-chevron-down ml-1.5 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute left-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="bg-white rounded-xl shadow-xl py-2 border border-gray-100 ring-1 ring-black/5">
                                <a href="{{ route('infografis') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium">
                                    <i class="fas fa-chart-line mr-2.5 text-blue-500 w-4 text-center"></i>
                                    <span>Infografis Desa</span>
                                </a>
                                <a href="{{ route('statistik.kependudukan') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium">
                                    <i class="fas fa-chart-pie mr-2.5 text-blue-500 w-4 text-center"></i>
                                    <span>Statistik Data Desa</span>
                                </a>
                                <a href="{{ route('publikasi.desa.cantik') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium">
                                    <i class="fas fa-file-invoice mr-2.5 text-blue-500 w-4 text-center"></i>
                                    <span>Publikasi Desa Cantik</span>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li><a href="{{ route('peta-desa') }}" class="text-gray-700 hover:text-blue-600 transition">Peta Desa</a></li>
                    <li><a href="{{ route('galeri') }}" class="text-gray-700 hover:text-blue-600 transition">Galeri</a></li>
                    <li><a href="{{ route('berita') }}" class="text-gray-700 hover:text-blue-600 transition">Berita</a></li>
                    <li><a href="{{ route('ppid') }}" class="text-gray-700 hover:text-blue-600 transition">PPID</a></li>
                    <!-- <li><a href="#kontak" class="text-gray-700 hover:text-blue-600 transition">Kontak</a></li> -->
                </ul>
            </nav>
            
            <button class="md:hidden text-2xl text-gray-700" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

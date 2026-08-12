<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PPID Desa Sempan - Pejabat Pengelola Informasi dan Dokumentasi, akses dokumen publik desa">
    <title>PPID Desa Sempan</title>
    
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
        .doc-card {
            transition: all 0.3s ease;
        }
        .doc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        .category-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    @php
        $peraturan = $documents->where('category', 'Peraturan Desa');
        $keuangan = $documents->where('category', 'Laporan Keuangan');
        $perencanaan = $documents->where('category', 'Perencanaan');
        $lainnya = $documents->where('category', 'Dokumen Lainnya');
    @endphp

    <!-- Hero Section -->
    <section class="relative h-96 flex items-center justify-center mt-20">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/90 to-purple-900/90"></div>
        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1920&q=80" alt="PPID Desa" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 fade-in">PPID Desa Sempan</h1>
            <p class="text-xl md:text-2xl fade-in">Pejabat Pengelola Informasi dan Dokumentasi</p>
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
                <span class="text-blue-600 font-semibold">PPID</span>
            </nav>
        </div>
    </section>

    <!-- PPID Info Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <p class="text-blue-600 font-semibold mb-2">Tentang PPID</p>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Informasi Publik</h2>
                    <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                    <p class="text-gray-600 leading-relaxed">
                        PPID (Pejabat Pengelola Informasi dan Dokumentasi) Desa Sempan bertugas mengelola dan menyediakan 
                        informasi publik yang dapat diakses oleh masyarakat sesuai dengan Undang-Undang Nomor 14 Tahun 2008 
                        tentang Keterbukaan Informasi Publik.
                    </p>
                </div>

                <!-- PPID Contact Info -->
                <div class="grid md:grid-cols-3 gap-6 mb-12">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-tie text-2xl text-white"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">PPID</h4>
                        <p class="text-gray-600 text-sm">Bapak Suharto, S.AP</p>
                        <p class="text-gray-500 text-xs">Sekretaris Desa</p>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 text-center">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-phone-alt text-2xl text-white"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Kontak</h4>
                        <p class="text-gray-600 text-sm">(0717) 123-4567</p>
                        <p class="text-gray-500 text-xs">Senin - Jumat, 08:00 - 16:00</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 text-center">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-2xl text-white"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Email</h4>
                        <p class="text-gray-600 text-sm">ppid@sempan.desa.id</p>
                        <p class="text-gray-500 text-xs">Respon dalam 1x24 jam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Document Categories -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Dokumen Publik</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Kategori Dokumen</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto mb-12">
                <a href="#peraturan-desa" class="block bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 cursor-pointer">
                    <div class="category-icon bg-blue-100 text-blue-600 mx-auto mb-4">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Peraturan Desa</h4>
                    <p class="text-gray-600 text-sm mb-4">Perdes, SK Kepala Desa</p>
                    <span class="inline-block px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-sm font-semibold">
                        {{ $peraturan->count() }} Dokumen
                    </span>
                </a>

                <a href="#laporan-keuangan" class="block bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 cursor-pointer">
                    <div class="category-icon bg-green-100 text-green-600 mx-auto mb-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Laporan Keuangan</h4>
                    <p class="text-gray-600 text-sm mb-4">APBDes, LPJ, Realisasi</p>
                    <span class="inline-block px-4 py-2 bg-green-50 text-green-600 rounded-full text-sm font-semibold">
                        {{ $keuangan->count() }} Dokumen
                    </span>
                </a>

                <a href="#perencanaan" class="block bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 cursor-pointer">
                    <div class="category-icon bg-orange-100 text-orange-600 mx-auto mb-4">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Perencanaan</h4>
                    <p class="text-gray-600 text-sm mb-4">RPJMDes, RKPDes</p>
                    <span class="inline-block px-4 py-2 bg-orange-50 text-orange-600 rounded-full text-sm font-semibold">
                        {{ $perencanaan->count() }} Dokumen
                    </span>
                </a>

                <a href="#dokumen-lainnya" class="block bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 cursor-pointer">
                    <div class="category-icon bg-purple-100 text-purple-600 mx-auto mb-4">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Dokumen Lainnya</h4>
                    <p class="text-gray-600 text-sm mb-4">Profil, Monografi, dll</p>
                    <span class="inline-block px-4 py-2 bg-purple-50 text-purple-600 rounded-full text-sm font-semibold">
                        {{ $lainnya->count() }} Dokumen
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Documents List -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <!-- Peraturan Desa -->
                <div class="mb-16" id="peraturan-desa">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-gavel text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Peraturan Desa</h3>
                            <p class="text-gray-600 text-sm">Peraturan dan Keputusan Kepala Desa</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($peraturan as $doc)
                        <div class="doc-card bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file-pdf text-red-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 mb-1">{{ $doc->title }}</h4>
                                        <p class="text-gray-600 text-sm mb-2">{{Str::limit($doc->description, 100)}}</p>
                                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                            <span><i class="fas fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($doc->published_date)->translatedFormat('d F Y') }}</span>
                                            <span><i class="fas fa-file mr-1"></i>PDF</span>
                                            <span><i class="fas fa-download mr-1"></i>{{ $doc->download_count }} unduhan</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('document.download', $doc->id) }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition whitespace-nowrap">
                                    <i class="fas fa-download mr-2"></i>
                                    Unduh
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-500">Belum ada dokumen peraturan desa.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Laporan Keuangan -->
                <div class="mb-16" id="laporan-keuangan">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Laporan Keuangan</h3>
                            <p class="text-gray-600 text-sm">Transparansi Keuangan Desa</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($keuangan as $doc)
                        <div class="doc-card bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file-excel text-green-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 mb-1">{{ $doc->title }}</h4>
                                        <p class="text-gray-600 text-sm mb-2">{{Str::limit($doc->description, 100)}}</p>
                                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                            <span><i class="fas fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($doc->published_date)->translatedFormat('d F Y') }}</span>
                                            <span><i class="fas fa-file mr-1"></i>PDF</span>
                                            <span><i class="fas fa-download mr-1"></i>{{ $doc->download_count }} unduhan</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('document.download', $doc->id) }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition whitespace-nowrap">
                                    <i class="fas fa-download mr-2"></i>
                                    Unduh
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-500">Belum ada dokumen laporan keuangan.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Perencanaan -->
                <div class="mb-16" id="perencanaan">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-orange-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-clipboard-list text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Dokumen Perencanaan</h3>
                            <p class="text-gray-600 text-sm">Rencana Pembangunan Desa</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($perencanaan as $doc)
                        <div class="doc-card bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file-pdf text-orange-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 mb-1">{{ $doc->title }}</h4>
                                        <p class="text-gray-600 text-sm mb-2">{{Str::limit($doc->description, 100)}}</p>
                                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                            <span><i class="fas fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($doc->published_date)->translatedFormat('d F Y') }}</span>
                                            <span><i class="fas fa-file mr-1"></i>PDF</span>
                                            <span><i class="fas fa-download mr-1"></i>{{ $doc->download_count }} unduhan</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('document.download', $doc->id) }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition whitespace-nowrap">
                                    <i class="fas fa-download mr-2"></i>
                                    Unduh
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-500">Belum ada dokumen perencanaan.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Dokumen Lainnya -->
                <div class="mb-8" id="dokumen-lainnya">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-file-alt text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Dokumen Lainnya</h3>
                            <p class="text-gray-600 text-sm">Profil, Monografi, dan Dokumen Pendukung</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @forelse($lainnya as $doc)
                        <div class="doc-card bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file-pdf text-purple-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 mb-1">{{ $doc->title }}</h4>
                                        <p class="text-gray-600 text-sm mb-2">{{Str::limit($doc->description, 100)}}</p>
                                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                            <span><i class="fas fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($doc->published_date)->translatedFormat('d F Y') }}</span>
                                            <span><i class="fas fa-file mr-1"></i>PDF</span>
                                            <span><i class="fas fa-download mr-1"></i>{{ $doc->download_count }} unduhan</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('document.download', $doc->id) }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition whitespace-nowrap">
                                    <i class="fas fa-download mr-2"></i>
                                    Unduh
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-500">Belum ada dokumen lainnya.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Information Request Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center text-white">
                <i class="fas fa-question-circle text-5xl mb-6"></i>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Butuh Informasi Lainnya?</h2>
                <p class="text-lg mb-8 text-indigo-100">
                    Jika Anda membutuhkan informasi atau dokumen yang tidak tersedia di halaman ini, 
                    silakan ajukan permohonan informasi kepada PPID Desa Sempan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:ppid@sempan.desa.id?subject=Permohonan%20Informasi%20Publik" class="inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-600 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Ajukan Permohonan
                    </a>
                    <a href="tel:07171234567" class="inline-flex items-center justify-center px-8 py-4 bg-indigo-700 text-white rounded-full font-bold hover:bg-indigo-800 transition border-2 border-white">
                        <i class="fas fa-phone mr-2"></i>
                        Hubungi PPID
                    </a>
                </div>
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
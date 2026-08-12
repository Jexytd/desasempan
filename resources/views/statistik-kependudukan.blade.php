<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Statistik Data Desa Sempan - Informasi Statistik Kependudukan Desa">
    <title>Statistik Data Desa - Desa Sempan</title>
    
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
<body class="bg-[#0b1120] text-slate-100 min-h-screen flex flex-col">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Main Container -->
    <main class="flex-grow pt-28 pb-16">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left Sidebar Filters -->
                <div class="lg:col-span-3 space-y-6">
                    <div class="bg-[#131d31] border border-slate-800 rounded-xl p-5 shadow-xl">
                        <h2 class="text-lg font-bold text-white uppercase tracking-wider mb-5 flex items-center">
                            <span>STATISTIK DATA DESA SEMPAN</span>
                        </h2>

                        <!-- Filter Tahun -->
                        <div class="mb-6">
                            <label class="block text-xs font-semibold uppercase text-slate-400 mb-2 flex items-center gap-1.5">
                                <i class="fas fa-calendar-alt text-blue-400"></i>
                                <span>Filter Tahun</span>
                            </label>
                            <form id="filterForm" action="{{ route('statistik.kependudukan') }}" method="GET">
                                <input type="hidden" name="kategori" value="{{ $currentKategori }}">
                                <select name="tahun" onchange="document.getElementById('filterForm').submit()" class="w-full bg-[#1e293b] text-white border border-blue-500/50 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium cursor-pointer">
                                    @foreach($availableYears as $year)
                                        <option value="{{ $year }}" {{ $currentTahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <!-- Pilihan Data Navigation -->
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold uppercase text-slate-400 mb-3 pb-2 border-b border-slate-800">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-list-ul text-blue-400"></i>
                                    Pilihan Data
                                </span>
                                <i class="fas fa-chevron-up text-xs"></i>
                            </div>
                            <div class="space-y-1 max-h-[420px] overflow-y-auto pr-1">
                                @php
                                    // Icon mapping for known category slugs
                                    $iconMap = [
                                        'penduduk'         => 'fa-users',
                                        'wilayah'          => 'fa-map-marked-alt',
                                        'usia'             => 'fa-clock',
                                        'pendidikan'       => 'fa-graduation-cap',
                                        'pekerjaan'        => 'fa-briefcase',
                                        'agama'            => 'fa-mosque',
                                        'kewarganegaraan'  => 'fa-globe',
                                        'cacat'            => 'fa-heart-broken',
                                        'tenaga_kerja'     => 'fa-user-tie',
                                        'lembaga_ekonomi'  => 'fa-coins',
                                        'kesehatan'        => 'fa-heartbeat',
                                        'kemiskinan'       => 'fa-hand-holding-heart',
                                        'perumahan'        => 'fa-home',
                                        'pertanian'        => 'fa-seedling',
                                        'peternakan'       => 'fa-fish',
                                        'pariwisata'       => 'fa-umbrella-beach',
                                        'bencana_alam'     => 'fa-exclamation-triangle',
                                        'keamanan'         => 'fa-shield-alt',
                                        'keagamaan'        => 'fa-place-of-worship',
                                        'infrastruktur'    => 'fa-road',
                                        'sosial'           => 'fa-hands-helping',
                                        'umkm'             => 'fa-store',
                                        'fasilitas_pendidikan' => 'fa-school',
                                        'fasilitas_kesehatan'  => 'fa-hospital',
                                    ];
                                @endphp

                                @foreach($allKategori as $key => $cat)
                                    <a href="{{ route('statistik.kependudukan', ['kategori' => $key, 'tahun' => $currentTahun]) }}" 
                                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm transition-all duration-150 font-medium {{ $currentKategori === $key ? 'bg-blue-600/30 text-blue-400 border border-blue-500/40 shadow-sm' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                                        <i class="fas {{ $iconMap[$key] ?? 'fa-chart-bar' }} w-4 text-center text-xs"></i>
                                        <span>{{ is_array($cat) ? $cat['label'] : $cat }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Main Content Panel -->
                <div class="lg:col-span-9 space-y-6">
                    <div class="bg-[#131d31] border border-slate-800 rounded-xl p-6 shadow-xl">
                        
                        <!-- Dynamic Section Title in Bright Green -->
                        <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
                            <h1 class="text-2xl md:text-3xl font-extrabold text-emerald-400 text-center md:text-left tracking-wide leading-snug">
                                {{ $pageTitle }}
                            </h1>
                            
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('statistik.export.kategori', ['year' => $currentTahun, 'category' => $currentKategori]) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-lg shadow-emerald-900/20 text-sm">
                                    <i class="fas fa-file-excel"></i>
                                    <span>Export Kategori Ini</span>
                                </a>
                                <a href="{{ route('statistik.export', ['year' => $currentTahun]) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-lg shadow-blue-900/20 text-sm">
                                    <i class="fas fa-file-excel"></i>
                                    <span>Export Semua Kategori</span>
                                </a>
                                @if(isset($fileExcel) && $fileExcel->file_path)
                                    <a href="{{ route('statistik.download', ['year' => $currentTahun, 'category' => $currentKategori]) }}" class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-600 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-lg text-sm">
                                        <i class="fas fa-download"></i>
                                        <span>Download File Asli</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Table Wrapper -->
                        <div class="bg-[#0f172a] border border-slate-800 rounded-lg overflow-hidden shadow-inner">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-slate-300">
                                    @php
                                        // Auto-detect if this category actually uses gender data by checking if any row has non-zero values
                                        $hasGenderData = collect($items)->sum('jumlah_laki') > 0 || collect($items)->sum('jumlah_perempuan') > 0;
                                    @endphp
                                    <thead class="bg-[#1e293b]/90 text-xs font-bold text-slate-200 uppercase tracking-wider border-b border-slate-700/80">
                                        <tr>
                                            <th scope="col" class="px-5 py-4 w-12 text-center">No.</th>
                                            <th scope="col" class="px-5 py-4">{{ $kategoriLabel }}</th>
                                            
                                            @if($currentKategori === 'wilayah')
                                                <th scope="col" class="px-5 py-4 text-center">RT</th>
                                                <th scope="col" class="px-5 py-4 text-center">RW</th>
                                            @else
                                                @if($hasGenderData)
                                                    <th scope="col" class="px-5 py-4 text-center">Laki-laki</th>
                                                    <th scope="col" class="px-5 py-4 text-center">Perempuan</th>
                                                @endif
                                                <th scope="col" class="px-5 py-4 text-center">
                                                    {{ $currentKategori === 'lembaga_ekonomi' ? 'Jumlah Unit' : 'Jumlah' }}
                                                </th>
                                            @endif
                                            <th scope="col" class="px-5 py-4 text-center w-28">Periode</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-800/80">
                                        @forelse($items as $index => $row)
                                            <tr class="hover:bg-slate-800/50 transition">
                                                <td class="px-5 py-3.5 text-center text-slate-400 font-medium">{{ $index + 1 }}</td>
                                                <td class="px-5 py-3.5 font-medium text-white">{{ $row->label }}</td>

                                                @if($currentKategori === 'wilayah')
                                                    @php
                                                        $extra   = $row->extra_data ?? [];
                                                        $rtList  = $extra['rt_list'] ?? $row->sub_label ?? '-';
                                                        $rwList  = $extra['rw_list'] ?? '-';
                                                    @endphp
                                                    <td class="px-5 py-3.5 text-center text-slate-300">{{ $rtList ?: '-' }}</td>
                                                    <td class="px-5 py-3.5 text-center text-slate-300">{{ $rwList ?: '-' }}</td>
                                                @else
                                                    @if($hasGenderData)
                                                        <td class="px-5 py-3.5 text-center text-blue-400 font-medium">{{ number_format($row->jumlah_laki) }}</td>
                                                        <td class="px-5 py-3.5 text-center text-pink-400 font-medium">{{ number_format($row->jumlah_perempuan) }}</td>
                                                    @endif
                                                    <td class="px-5 py-3.5 text-center text-emerald-400 font-bold">{{ number_format($row->jumlah_total) }}</td>
                                                @endif

                                                <td class="px-5 py-3.5 text-center text-slate-400 text-xs font-mono">{{ $row->tahun }}</td>
                                            </tr>
                                        @empty
                                            <!-- Empty State matching uploaded screenshot -->
                                            <tr>
                                                <td colspan="7" class="px-6 py-20 text-center">
                                                    <div class="flex flex-col items-center justify-center space-y-3">
                                                        <div class="w-16 h-20 border-2 border-slate-700 rounded-lg flex items-center justify-center bg-slate-900/60 mb-2">
                                                            <i class="far fa-file-alt text-3xl text-slate-500"></i>
                                                        </div>
                                                        <h3 class="text-xl font-bold text-white tracking-wide">Data Tidak Tersedia</h3>
                                                        <p class="text-slate-400 text-sm">
                                                            Belum ada data {{ $kategoriLabel }} untuk tahun {{ $currentTahun }}
                                                        </p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Footer Attribution -->
                        <div class="mt-6 text-xs text-slate-400 italic">
                            <span>Sumber: Profil Desa Sempan, {{ $currentTahun }}</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer Component -->
    @include('components.footer')
</body>
</html>

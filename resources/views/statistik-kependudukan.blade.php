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

        /* Desktop (lg+): card body selalu terbuka, chevron tersembunyi */
        @media (min-width: 1024px) {
            .accordion-body { display: flex !important; }
            .chevron-icon { display: none !important; }
            .accordion-header { cursor: default !important; }
        }

        /* Drawer slide-in animation */
        .drawer-overlay {
            transition: opacity 0.3s ease;
        }
        .drawer-panel {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .drawer-closed {
            pointer-events: none;
        }
        .drawer-closed .drawer-overlay {
            opacity: 0;
        }
        .drawer-closed .drawer-panel {
            transform: translateX(100%);
        }
        .drawer-open {
            pointer-events: auto;
        }
        .drawer-open .drawer-overlay {
            opacity: 1;
        }
        .drawer-open .drawer-panel {
            transform: translateX(0);
        }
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
            
            <!-- Header Section with Title, Year Filter, and Global Export -->
            <div class="bg-[#131d31] border border-slate-800 rounded-xl p-6 shadow-xl mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <h1 class="text-2xl md:text-3xl font-extrabold text-emerald-400 text-center md:text-left tracking-wide leading-snug">
                    {{ $pageTitle }}
                </h1>
                
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <form id="filterForm" action="{{ route('statistik.kependudukan') }}" method="GET" class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-400"><i class="fas fa-calendar-alt text-blue-400 mr-1"></i> Tahun:</label>
                        <select name="tahun" onchange="document.getElementById('filterForm').submit()" class="bg-[#1e293b] text-white border border-blue-500/50 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium cursor-pointer">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $currentTahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                    
                    <a href="{{ route('statistik.export', ['year' => $currentTahun]) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-lg shadow-blue-900/20 text-sm">
                        <i class="fas fa-file-excel"></i>
                        <span>Export Semua Kategori</span>
                    </a>
                </div>
            </div>

            <!-- Grid of Category Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                @php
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
                    $previewLimit = 5;
                @endphp

                @foreach($allKategori as $key => $cat)
                    @php
                        $kategoriLabel = is_array($cat) ? $cat['label'] : $cat;
                        $sumberText = is_array($cat) ? ($cat['sumber'] ?? null) : null;
                        $items = $allData->get($key, collect([]));
                        $hasData = $items->isNotEmpty();
                        $totalItems = $items->count();
                        $previewItems = $items->take($previewLimit);
                        $hasMore = $totalItems > $previewLimit;
                        $hasGenderData = $hasData && ($items->sum('jumlah_laki') > 0 || $items->sum('jumlah_perempuan') > 0);
                        $grandTotal = $items->sum('jumlah_total');
                        
                        // Encode full data as JSON for modal consumption
                        $itemsJson = $hasData ? $items->map(function($row) use ($key) {
                            $data = [
                                'label' => $row->label,
                                'jumlah_total' => $row->jumlah_total,
                                'jumlah_laki' => $row->jumlah_laki ?? 0,
                                'jumlah_perempuan' => $row->jumlah_perempuan ?? 0,
                            ];
                            if ($key === 'wilayah') {
                                $extra = $row->extra_data ?? [];
                                $data['rt_list'] = $extra['rt_list'] ?? $row->sub_label ?? '-';
                                $data['rw_list'] = $extra['rw_list'] ?? '-';
                            }
                            return $data;
                        })->values()->toJson() : '[]';
                    @endphp

                    <div class="bg-[#131d31] border border-slate-800 rounded-xl flex flex-col overflow-hidden shadow-lg hover:border-slate-700 transition-colors accordion-card">
                        <!-- Card Header -->
                        <div class="accordion-header cursor-pointer bg-[#1e293b]/80 px-5 py-4 border-b border-slate-700/80 flex items-center justify-between transition-colors hover:bg-slate-700/50">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-3">
                                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                                        <i class="fas {{ $iconMap[$key] ?? 'fa-chart-bar' }} text-blue-400"></i>
                                        {{ $kategoriLabel }}
                                    </h2>
                                    @if($hasData)
                                        <span class="text-xs text-slate-500 font-medium">({{ $totalItems }})</span>
                                    @endif
                                    <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-300 chevron-icon"></i>
                                </div>
                                @if($sumberText)
                                    <div class="text-[11px] text-slate-400 font-normal flex items-center gap-1">
                                        <i class="fas fa-database text-slate-500 text-[10px]"></i>
                                        <span>Sumber: <strong class="text-slate-300">{{ $sumberText }}</strong></span>
                                    </div>
                                @endif
                            </div>
                            @if($hasData)
                                <a href="{{ route('statistik.export.kategori', ['year' => $currentTahun, 'category' => $key]) }}" class="text-emerald-400 hover:text-emerald-300 text-xs font-medium transition-colors export-btn relative z-10 bg-slate-800/50 px-2.5 py-1 rounded-md" title="Export {{ $kategoriLabel }}">
                                    <i class="fas fa-file-excel mr-1"></i>Export
                                </a>
                            @endif
                        </div>

                        <!-- Card Body (Summary) -->
                        <div class="accordion-body hidden flex-col">
                            @if($hasData)
                                <div class="px-5 py-3 space-y-0">
                                    @foreach($previewItems as $row)
                                        <div class="py-2 border-b border-slate-800/50 last:border-b-0">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-slate-300 truncate mr-3">{{ $row->label }}</span>
                                                <span class="text-sm font-semibold text-emerald-400 whitespace-nowrap tabular-nums">{{ (floor($row->jumlah_total) == $row->jumlah_total) ? number_format($row->jumlah_total, 0, ',', '.') : number_format($row->jumlah_total, 2, ',', '.') }}</span>
                                            </div>

                                            @if($key === 'wilayah')
                                                @php
                                                    $extra = $row->extra_data ?? [];
                                                    $rtList = $extra['rt_list'] ?? ($row->sub_label ?? null);
                                                    $rwList = $extra['rw_list'] ?? null;
                                                @endphp
                                                @if($rtList || $rwList)
                                                    <div class="flex items-center gap-3 mt-1 text-xs text-slate-400">
                                                        @if($rtList)
                                                            <span><strong class="text-slate-300">RT:</strong> {{ $rtList }}</span>
                                                        @endif
                                                        @if($rwList)
                                                            <span><strong class="text-slate-300">RW:</strong> {{ $rwList }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            @elseif(($row->jumlah_laki ?? 0) > 0 || ($row->jumlah_perempuan ?? 0) > 0)
                                                <div class="flex items-center gap-3 mt-1 text-xs text-slate-400">
                                                    <span><strong class="text-blue-400">Laki-Laki:</strong> {{ (floor($row->jumlah_laki) == $row->jumlah_laki) ? number_format($row->jumlah_laki, 0, ',', '.') : number_format($row->jumlah_laki, 2, ',', '.') }}</span>
                                                    <span><strong class="text-pink-400">Perempuan:</strong> {{ (floor($row->jumlah_perempuan) == $row->jumlah_perempuan) ? number_format($row->jumlah_perempuan, 0, ',', '.') : number_format($row->jumlah_perempuan, 2, ',', '.') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                @php
                                    $dataItems = $items->map(function ($row) use ($key) {
                                        $d = [
                                            'label' => $row->label,
                                            'jumlah_total' => $row->jumlah_total,
                                            'jumlah_laki' => $row->jumlah_laki ?? 0,
                                            'jumlah_perempuan' => $row->jumlah_perempuan ?? 0,
                                        ];

                                        if ($key === 'wilayah') {
                                            $extra = $row->extra_data ?? [];

                                            $d['rt_list'] = $extra['rt_list'] ?? ($row->sub_label ?? '-');
                                            $d['rw_list'] = $extra['rw_list'] ?? '-';
                                        }

                                        return $d;
                                    })->values();
                                @endphp

                                <!-- Footer: Total + Lihat Selengkapnya -->
                                <div class="px-5 py-3 bg-[#0f172a]/50 border-t border-slate-800/60 flex items-center justify-between gap-2">
                                    <span class="text-xs text-slate-400">Total: <strong class="text-white">{{ number_format($grandTotal) }}</strong></span>
                                    @if($hasMore)
                                        <button 
                                            type="button"
                                            class="open-drawer-btn text-xs font-medium text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1"
                                            data-label="{{ $kategoriLabel }}"
                                            data-category="{{ $key }}"
                                            data-items='@json($dataItems)'
                                            data-has-gender="{{ $hasGenderData ? '1' : '0' }}"
                                            data-is-wilayah="{{ $key === 'wilayah' ? '1' : '0' }}"
                                            data-export-url="{{ route('statistik.export.kategori', ['year' => $currentTahun, 'category' => $key]) }}"
                                        >
                                            Lihat Selengkapnya
                                            <i class="fas fa-arrow-right text-[10px]"></i>
                                        </button>
                                    @endif
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center py-8 text-center px-5">
                                    <div class="w-10 h-10 rounded-full bg-slate-800/50 flex items-center justify-center mb-2.5">
                                        <i class="fas fa-folder-open text-slate-600 text-lg"></i>
                                    </div>
                                    <h3 class="text-slate-400 font-medium text-sm mb-0.5">Data Belum Diisi</h3>
                                    <p class="text-slate-600 text-xs">Belum ada data untuk tahun {{ $currentTahun }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Footer Attribution -->
            <div class="mt-8 text-center text-xs text-slate-500 italic">
                <span>Sumber: Profil Desa Sempan, {{ $currentTahun }}</span>
            </div>

        </div>
    </main>

    <!-- ============================================ -->
    <!-- Detail Drawer / Slide-over Modal             -->
    <!-- ============================================ -->
    <div id="detailDrawer" class="fixed inset-0 z-[9999] drawer-closed">
        <!-- Backdrop overlay -->
        <div class="drawer-overlay fixed inset-0 bg-black/60 backdrop-blur-sm" id="drawerBackdrop"></div>
        
        <!-- Drawer panel -->
        <div class="drawer-panel fixed top-0 right-0 h-full w-full sm:w-[480px] md:w-[540px] bg-[#0f172a] border-l border-slate-700 shadow-2xl flex flex-col">
            <!-- Drawer Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700 bg-[#131d31]">
                <h3 id="drawerTitle" class="text-lg font-bold text-white flex items-center gap-2"></h3>
                <button type="button" id="drawerCloseBtn" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 flex items-center justify-center transition-colors text-slate-400 hover:text-white">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
            
            <!-- Drawer Body (scrollable) -->
            <div class="flex-1 overflow-y-auto px-6 py-4" id="drawerBody">
                <!-- Table will be injected here by JS -->
            </div>
            
            <!-- Drawer Footer -->
            <div class="px-6 py-3 border-t border-slate-700 bg-[#131d31] flex items-center justify-between gap-3">
                <span id="drawerTotalLabel" class="text-sm text-slate-400"></span>
                <a id="drawerExportBtn" href="#" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-2 px-4 rounded-lg transition-colors text-sm">
                    <i class="fas fa-file-excel"></i>
                    Export Data Lengkap
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Component -->
    @include('components.footer')
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // =============================
        // Accordion (mobile only)
        // =============================
        const lgBreakpoint = 1024;
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', function(e) {
                if (window.innerWidth >= lgBreakpoint) return;
                if (e.target.closest('a')) return;
                
                const body = this.nextElementSibling;
                const icon = this.querySelector('.chevron-icon');
                
                body.classList.toggle('hidden');
                icon.classList.toggle('rotate-180', !body.classList.contains('hidden'));
            });
        });

        // =============================
        // Drawer / Slide-over
        // =============================
        const drawer = document.getElementById('detailDrawer');
        const drawerTitle = document.getElementById('drawerTitle');
        const drawerBody = document.getElementById('drawerBody');
        const drawerTotalLabel = document.getElementById('drawerTotalLabel');
        const drawerExportBtn = document.getElementById('drawerExportBtn');
        const drawerCloseBtn = document.getElementById('drawerCloseBtn');
        const drawerBackdrop = document.getElementById('drawerBackdrop');

        function openDrawer(label, items, hasGender, isWilayah, exportUrl) {
            drawerTitle.innerHTML = '<i class="fas fa-table text-blue-400"></i> ' + label;
            drawerExportBtn.href = exportUrl;

            // Build table HTML
            let html = '<div class="overflow-x-auto rounded-lg border border-slate-800">';
            html += '<table class="w-full text-left text-sm text-slate-300">';
            
            // Table head
            html += '<thead class="bg-[#1e293b] text-xs font-semibold text-slate-400 uppercase tracking-wider sticky top-0">';
            html += '<tr>';
            html += '<th class="px-4 py-3 w-10 text-center">No</th>';
            html += '<th class="px-4 py-3">Uraian</th>';
            if (isWilayah) {
                html += '<th class="px-4 py-3 text-center">RT</th>';
                html += '<th class="px-4 py-3 text-center">RW</th>';
            } else {
                if (hasGender) {
                    html += '<th class="px-4 py-3 text-center">L</th>';
                    html += '<th class="px-4 py-3 text-center">P</th>';
                }
                html += '<th class="px-4 py-3 text-center">Jumlah</th>';
            }
            html += '</tr></thead>';
            
            // Table body
            html += '<tbody class="divide-y divide-slate-800/50">';
            let grandTotal = 0;
            let totalL = 0;
            let totalP = 0;
            const formatNum = (val) => Number(val).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            items.forEach((item, i) => {
                html += '<tr class="hover:bg-slate-800/30">';
                html += '<td class="px-4 py-2.5 text-center text-slate-500">' + (i + 1) + '</td>';
                html += '<td class="px-4 py-2.5 font-medium text-slate-200">' + item.label + '</td>';
                if (isWilayah) {
                    html += '<td class="px-4 py-2.5 text-center text-slate-300">' + (item.rt_list || '-') + '</td>';
                    html += '<td class="px-4 py-2.5 text-center text-slate-300">' + (item.rw_list || '-') + '</td>';
                } else {
                    if (hasGender) {
                        html += '<td class="px-4 py-2.5 text-center text-blue-400">' + formatNum(item.jumlah_laki) + '</td>';
                        html += '<td class="px-4 py-2.5 text-center text-pink-400">' + formatNum(item.jumlah_perempuan) + '</td>';
                        totalL += Number(item.jumlah_laki);
                        totalP += Number(item.jumlah_perempuan);
                    }
                    html += '<td class="px-4 py-2.5 text-center text-emerald-400 font-bold">' + formatNum(item.jumlah_total) + '</td>';
                }
                grandTotal += Number(item.jumlah_total);
                html += '</tr>';
            });

            // Total row (only for non-wilayah)
            if (!isWilayah) {
                html += '<tr class="bg-[#1e293b]/60 font-bold">';
                html += '<td class="px-4 py-3 text-center"></td>';
                html += '<td class="px-4 py-3 text-white">Total</td>';
                if (hasGender) {
                    html += '<td class="px-4 py-3 text-center text-blue-400">' + formatNum(totalL) + '</td>';
                    html += '<td class="px-4 py-3 text-center text-pink-400">' + formatNum(totalP) + '</td>';
                }
                html += '<td class="px-4 py-3 text-center text-emerald-400">' + formatNum(grandTotal) + '</td>';
                html += '</tr>';
            }
            
            html += '</tbody></table></div>';

            drawerBody.innerHTML = html;
            drawerTotalLabel.textContent = items.length + ' data';
            
            // Open drawer
            drawer.classList.remove('drawer-closed');
            drawer.classList.add('drawer-open');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            drawer.classList.remove('drawer-open');
            drawer.classList.add('drawer-closed');
            document.body.style.overflow = '';
        }

        // Attach click handlers to all "Lihat Selengkapnya" buttons
        document.querySelectorAll('.open-drawer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const label = this.dataset.label;
                const items = JSON.parse(this.dataset.items);
                const hasGender = this.dataset.hasGender === '1';
                const isWilayah = this.dataset.isWilayah === '1';
                const exportUrl = this.dataset.exportUrl;
                openDrawer(label, items, hasGender, isWilayah, exportUrl);
            });
        });

        // Close handlers
        drawerCloseBtn.addEventListener('click', closeDrawer);
        drawerBackdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && drawer.classList.contains('drawer-open')) {
                closeDrawer();
            }
        });
    });
    </script>
</body>
</html>

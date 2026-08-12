<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Publikasi Desa Cantik - Data & Informasi Statistik Desa">
    <title>Publikasi Desa Cantik - Desa Sempan</title>
    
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
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Hero Title Section -->
    <section class="pt-28 pb-12 bg-slate-900 border-b border-slate-800">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-3">Publikasi Desa Cantik</h1>
                <p class="text-slate-400 text-base md:text-lg">Dokumen publikasi statistik dan data statistik sektoral Desa Sempan (Desa Cinta Statistik)</p>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <main class="flex-grow py-10 bg-slate-950">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <!-- Search Bar -->
                <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <form action="{{ route('publikasi.desa.cantik') }}" method="GET" class="w-full md:w-96 flex">
                        <div class="relative w-full">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari publikasi..." class="w-full bg-slate-900 text-white placeholder-slate-500 pl-10 pr-4 py-2.5 rounded-lg border border-slate-800 focus:outline-none focus:border-blue-500 text-sm">
                            <i class="fas fa-search absolute left-3.5 top-3 text-slate-500 text-sm"></i>
                        </div>
                    </form>
                    <div class="text-slate-400 text-sm">
                        Total: <span class="font-semibold text-white">{{ $publikasis->total() }}</span> Publikasi
                    </div>
                </div>

                <!-- Table View -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-2xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-300">
                            <thead class="bg-slate-800/80 text-xs uppercase tracking-wider text-slate-400 font-semibold border-b border-slate-700/60">
                                <tr>
                                    <th scope="col" class="px-6 py-4">Judul</th>
                                    <th scope="col" class="px-6 py-4">Cover</th>
                                    <th scope="col" class="px-6 py-4">Jadwal Rilis</th>
                                    <th scope="col" class="px-6 py-4">Status Rilis</th>
                                    <th scope="col" class="px-6 py-4 text-right">File Publikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/70">
                                @forelse($publikasis as $item)
                                    <tr class="hover:bg-slate-800/50 transition duration-150">
                                        <td class="px-6 py-4 font-medium text-white max-w-xs">
                                            <div class="line-clamp-2">{{ $item->judul }}</div>
                                            @if($item->deskripsi)
                                                <div class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $item->deskripsi }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($item->cover)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($item->cover) }}" alt="{{ $item->judul }}" class="h-16 w-12 object-cover rounded shadow border border-slate-700">
                                            @else
                                                <div class="h-16 w-12 bg-slate-800 border border-slate-700 rounded flex items-center justify-center text-slate-600">
                                                    <i class="fas fa-file-image text-xl"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-300">
                                            {{ $item->jadwal_rilis ? \Carbon\Carbon::parse($item->jadwal_rilis)->translatedFormat('d F Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($item->status_rilis === 'Sudah Rilis')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-400 border border-emerald-800/50">
                                                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-400"></span>
                                                    {{ $item->status_rilis }}
                                                </span>
                                            @elseif($item->status_rilis === 'Belum Rilis')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-950 text-amber-400 border border-amber-800/50">
                                                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-amber-400"></span>
                                                    {{ $item->status_rilis }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                                                    {{ $item->status_rilis }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            @if($item->file_publikasi)
                                                <a href="{{ route('publikasi.download', $item->id) }}" class="inline-flex items-center px-3.5 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-lg transition shadow-md group">
                                                    <i class="fas fa-download mr-1.5 group-hover:translate-y-0.5 transition-transform"></i>
                                                    Unduh
                                                </a>
                                            @else
                                                <span class="text-xs text-slate-500 italic">Belum Ada File</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-16 text-center text-slate-500">
                                            <div class="flex flex-col items-center justify-center space-y-3">
                                                <i class="fas fa-folder-open text-4xl text-slate-600 mb-1"></i>
                                                <p class="text-base text-slate-400 font-medium">Belum ada publikasi yang tersedia.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($publikasis->hasPages())
                        <div class="px-6 py-4 bg-slate-900 border-t border-slate-800">
                            {{ $publikasis->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('components.footer')
</body>
</html>

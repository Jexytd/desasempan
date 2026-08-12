<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Test</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-900 text-white p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">Dashboard Test</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-zinc-800 p-6 rounded-lg">
                <div class="text-sm text-zinc-400">Total Berita</div>
                <div class="text-2xl font-bold">{{ $totalBerita }}</div>
            </div>
            <div class="bg-zinc-800 p-6 rounded-lg">
                <div class="text-sm text-zinc-400">Total Dokumen</div>
                <div class="text-2xl font-bold">{{ $totalDokumen }}</div>
            </div>
            <div class="bg-zinc-800 p-6 rounded-lg">
                <div class="text-sm text-zinc-400">Total Views</div>
                <div class="text-2xl font-bold">{{ number_format($totalViews) }}</div>
            </div>
            <div class="bg-zinc-800 p-6 rounded-lg">
                <div class="text-sm text-zinc-400">Draft</div>
                <div class="text-2xl font-bold">{{ $totalDraft }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-bold mb-4">Berita Terbaru</h2>
                <div class="bg-zinc-800 rounded-lg divide-y divide-zinc-700">
                    @foreach($recentBerita as $berita)
                        <div class="p-4">
                            <div class="font-medium">{{ $berita->judul }}</div>
                            <div class="text-sm text-zinc-400 mt-1">
                                {{ $berita->created_at->diffForHumans() }} • {{ ucfirst($berita->status) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold mb-4">Dokumen Terbaru</h2>
                <div class="bg-zinc-800 rounded-lg divide-y divide-zinc-700">
                    @foreach($recentDokumen as $dokumen)
                        <div class="p-4">
                            <div class="font-medium">{{ $dokumen->nama_dokumen }}</div>
                            <div class="text-sm text-zinc-400 mt-1">
                                {{ $dokumen->created_at->format('d M Y') }} • {{ $dokumen->file_size_formatted }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8">
            <p class="text-zinc-400">Logged in as: {{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>

<x-layouts.app.sidebar title="Dashboard">
    <div class="flex h-full w-full flex-1 flex-col gap-8">
        
        <!-- Welcome Section -->
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Dashboard</flux:heading>
                <flux:subheading>Selamat datang kembali, {{ auth()->user()->name }}!</flux:subheading>
            </div>
            <div class="flex gap-3">
                <flux:button href="#" icon="pencil-square" variant="primary">Buat Berita</flux:button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Berita -->
            <div class="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">
                        <flux:icon.newspaper class="size-6" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Berita</div>
                        <div class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $totalBerita }}</div>
                    </div>
                </div>
            </div>

            <!-- Dokumen PPID -->
            <div class="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-400">
                        <flux:icon.folder-open class="size-6" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Dokumen PPID</div>
                        <div class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $totalDokumen }}</div>
                    </div>
                </div>
            </div>

            <!-- Total Views -->
            <div class="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-violet-50 text-violet-600 dark:bg-violet-900/20 dark:text-violet-400">
                        <flux:icon.chart-bar class="size-6" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Views</div>
                        <div class="text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($totalViews) }}</div>
                    </div>
                </div>
            </div>

            <!-- Draft -->
            <div class="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-50 text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                        <flux:icon.document-text class="size-6" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Draft Berita</div>
                        <div class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $totalDraft }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Recent News -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <flux:heading size="lg">Berita Terbaru</flux:heading>
                    <flux:link href="#">Lihat Semua</flux:link>
                </div>
                
                <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse($recentBerita as $berita)
                            <div class="flex items-center gap-4 p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $berita->judul }}</div>
                                    <div class="flex items-center gap-2 mt-1 text-xs text-zinc-500">
                                        <span>{{ $berita->created_at->diffForHumans() }}</span>
                                        <span>&bull;</span>
                                        <span class="{{ $berita->status === 'published' ? 'text-green-600 dark:text-green-400' : 'text-orange-600 dark:text-orange-400' }}">
                                            {{ ucfirst($berita->status) }}
                                        </span>
                                    </div>
                                </div>
                                <flux:button icon="chevron-right" size="sm" variant="ghost" href="#" />
                            </div>
                        @empty
                            <div class="p-4 text-center text-sm text-zinc-500">Belum ada berita</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Documents -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <flux:heading size="lg">Dokumen Terbaru</flux:heading>
                    <flux:link href="#">Lihat Semua</flux:link>
                </div>
                
                <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse($recentDokumen as $dokumen)
                            <div class="flex items-center gap-4 p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $dokumen->nama_dokumen }}</div>
                                    <div class="flex items-center gap-2 mt-1 text-xs text-zinc-500">
                                        <span>{{ $dokumen->created_at->format('d M Y') }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $dokumen->file_size_formatted ?? 'File' }}</span>
                                    </div>
                                </div>
                                <flux:button icon="arrow-down-tray" size="sm" variant="ghost" href="#" />
                            </div>
                        @empty
                            <div class="p-4 text-center text-sm text-zinc-500">Belum ada dokumen</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app.sidebar>

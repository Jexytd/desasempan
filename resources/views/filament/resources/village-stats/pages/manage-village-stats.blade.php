<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        
        <!-- Year Selector -->
        <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="fi-section-content p-6" style="display: flex; align-items: center; justify-content: space-between;">
                <h2 style="font-size: 1.125rem; font-weight: 600;">Pengaturan Data Statistik</h2>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span style="font-size: 0.875rem; font-weight: 500;">Tahun:</span>
                    <select
                        wire:model.live="year"
                        class="dark:border-gray-700 dark:text-white"
                        style="
                            padding: 0.5rem 2rem 0.5rem 0.75rem;
                            border-radius: 0.5rem;
                            border: 1px solid #374151;
                            background-color: #111827;
                            color: white;
                            font-size: 0.875rem;
                            outline: none;
                            cursor: pointer;
                            min-width: 120px;
                            color-scheme: dark;
                        "
                    >
                        @for($i = date('Y') + 1; $i >= 2023; $i--)
                            <option
                                value="{{ $i }}"
                                style="background-color: #111827; color: white;"
                            >
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem;">
            @foreach($categories as $category)
                @php
                    $hasData = isset($statsData[$category['slug']]);
                    $recordData = $hasData ? $statsData[$category['slug']]['data'] : null;
                    
                    $previewText = 'Belum Ada Data';
                    $badgeColor = 'gray';

                    if ($hasData) {
                        $previewText = 'Data Tersedia';
                        $badgeColor = 'success';
                        if (is_array($recordData)) {
                            if (isset($recordData['wilayah_items'])) {
                                $previewText = count($recordData['wilayah_items']) . ' Dusun';
                            } elseif (isset($recordData['population_total'])) {
                                $previewText = 'Total: ' . $recordData['population_total'];
                            } else {
                                $count = collect($recordData)->filter(fn($v) => $v !== null && $v !== '')->count();
                                $previewText = $count . ' Entri Terisi';
                            }
                        }
                    }
                @endphp
                
                <div 
                    wire:click="mountAction('editCategoryAction', { category: '{{ $category['slug'] }}' })"
                    class="fi-section rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 transition"
                    style="cursor: pointer; background-color: {{ $hasData ? 'rgba(var(--primary-500), 0.05)' : 'var(--bg-white)' }};"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';"
                    onmouseout="this.style.transform='none'; this.style.boxShadow='none';"
                >
                    <div class="fi-section-content" style="padding: 1.5rem; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                        
                        <div style="width: 3.5rem; height: 3.5rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background-color: {{ $hasData ? 'rgba(var(--primary-500), 0.1)' : 'rgba(156, 163, 175, 0.1)' }}; color: {{ $hasData ? 'rgb(var(--primary-600))' : 'rgb(156, 163, 175)' }};">
                            @svg($category['icon'], 'w-7 h-7', ['style' => 'width: 1.75rem; height: 1.75rem;'])
                        </div>
                        
                        <h3 style="font-size: 0.875rem; font-weight: 600; text-align: center;" class="text-gray-950 dark:text-white">
                            {{ $category['name'] }}
                        </h3>
                        
                        <x-filament::badge :color="$badgeColor">
                            {{ $previewText }}
                        </x-filament::badge>
                        
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>

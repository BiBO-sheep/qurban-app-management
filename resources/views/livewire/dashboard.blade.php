<main class="flex-1 p-8 flex flex-col gap-8">

    @if(!$tahunAktif)
    <div class="bg-red-500/20 border border-red-500 text-red-200 p-4 rounded-xl mb-4">
        ⚠️ <strong>Perhatian:</strong> Belum ada tahun Qurban yang aktif. Silakan masuk ke menu Settings untuk menambahkan Data Tahun terlebih dahulu agar wadah siap diisi data asli.
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <div class="xl:col-span-8 flex flex-col gap-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="relative overflow-hidden rounded-xl bg-surface/30 backdrop-blur-xl border border-outline-variant/30 p-6 border-b-4 border-b-surface-container-high group hover:border-b-primary transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg text-gray-400">Total Sapi</h3>
                        <span class="material-symbols-outlined text-primary">pets</span>
                    </div>
                    <span class="text-5xl font-bold text-white">{{ number_format($totalSapi) }}</span>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-surface/30 backdrop-blur-xl border border-outline-variant/30 p-6 border-b-4 border-b-surface-container-high group hover:border-b-tertiary transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg text-gray-400">Total Kambing</h3>
                        <span class="material-symbols-outlined text-tertiary">pets</span>
                    </div>
                    <span class="text-5xl font-bold text-white">{{ number_format($totalKambing) }}</span>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-surface/30 backdrop-blur-xl border border-outline-variant/30 p-6 border-b-4 border-b-surface-container-high group hover:border-b-secondary transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg text-gray-400">Total Mudhohi</h3>
                        <span class="material-symbols-outlined text-secondary">person</span>
                    </div>
                    <span class="text-5xl font-bold text-white">{{ number_format($totalMudhohi) }}</span>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-surface/30 backdrop-blur-xl border border-outline-variant/30 p-6 border-b-4 border-b-surface-container-high group hover:border-b-primary transition-colors">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg text-gray-400">Total Mustahiq</h3>
                        <span class="material-symbols-outlined text-primary">diversity_3</span>
                    </div>
                    <span class="text-5xl font-bold text-white">{{ number_format($totalMustahiq) }}</span>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl bg-surface/30 backdrop-blur-2xl border border-outline-variant/20 p-8 flex flex-col md:flex-row items-center justify-between gap-8 mt-4">
                <div class="flex-1 text-center md:text-left z-10">
                    <h2 class="text-3xl font-bold text-white mb-2">Status Distribusi</h2>
                    <p class="text-gray-400 mb-6 max-w-md">Pemotongan dan distribusi daging qurban sedang berlangsung. Tim lapangan terus memperbarui data secara real-time.</p>
                </div>

                <div class="relative w-48 h-48 flex-shrink-0 z-10">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle class="stroke-[#2a2a2a]" cx="50" cy="50" fill="none" r="42" stroke-width="10"></circle>
                        <circle class="stroke-primary" cx="50" cy="50" fill="none" r="42"
                            stroke-dasharray="263.89"
                            stroke-dashoffset="{{ 263.89 - (263.89 * $persentaseDistribusi / 100) }}"
                            stroke-linecap="round" stroke-width="10"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-4xl font-bold text-white">{{ $persentaseDistribusi }}%</span>
                        <span class="text-xs text-primary uppercase mt-1 tracking-widest">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="xl:col-span-4 h-full">
            <div class="h-full relative overflow-hidden rounded-xl bg-surface/20 backdrop-blur-xl border border-outline-variant/30 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-8 border-b border-outline-variant/20 pb-4">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">history</span> Aktivitas Terkini
                    </h3>
                </div>

                <div class="relative flex-1 overflow-y-auto pr-2 custom-scrollbar">
                    <div class="absolute left-[11px] top-2 bottom-4 w-[2px] bg-gradient-to-b from-secondary to-[#2a2a2a] opacity-50"></div>
                    <div class="flex flex-col gap-6">

                        @forelse($aktivitasTerkini as $aktivitas)
                        <div class="relative flex gap-4 items-start">
                            <div class="w-6 h-6 rounded-full bg-surface border-2 border-primary z-10 mt-1"></div>
                            <div>
                                <p class="text-white font-bold">Update Hewan: {{ $aktivitas->nomor_urut }}</p>
                                <p class="text-sm text-gray-400 mt-1">Status berubah menjadi: <strong>{{ $aktivitas->status }}</strong></p>
                                <span class="text-xs text-primary mt-2 block">{{ $aktivitas->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-gray-500 text-sm italic ml-8">Belum ada aktivitas terekam.</div>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

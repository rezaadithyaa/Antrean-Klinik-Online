<x-layouts.app title="Ringkasan Operasional Admin" role="admin">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Ringkasan Operasional Klinik</h1>
                <p class="text-sm text-slate-700 mt-1">Data sampel frontend: pantauan kunjungan harian, antrean poli, dan stok obat kritis.</p>
            </div>
            <x-button href="{{ url('/admin/antrean') }}">Kelola Panggilan Antrean</x-button>
        </div>

        {{-- Actionable Inventory Alert Banner --}}
        <div class="rounded-xl bg-amber-50 border border-amber-300 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-sm text-amber-950">
                <strong>Perhatian Inventory:</strong> Omeprazole 20mg tersisa 18 kapsul (menipis) dan Amoxicillin 500mg mendekati kedaluwarsa (Jan 2027).
            </div>
            <a href="{{ url('/admin/inventory') }}" class="text-xs font-bold text-amber-950 underline underline-offset-4 shrink-0">
                Periksa Inventory Obat
            </a>
        </div>

        {{-- Operational Strip (single unified ledger instead of 4 equal boxes) --}}
        <dl class="bg-white rounded-xl border border-[#DDD6CA] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#EAE5DC]">
            <div class="p-5">
                <dt class="text-xs font-semibold text-slate-600">Total Kunjungan Hari Ini</dt>
                <dd class="font-display text-3xl font-extrabold text-ink tabular-nums mt-1">64 Pasien</dd>
            </div>
            <div class="p-5">
                <dt class="text-xs font-semibold text-slate-600">Rata-rata Waktu Tunggu</dt>
                <dd class="font-display text-3xl font-extrabold text-primary-800 tabular-nums mt-1">11,5 Menit</dd>
            </div>
            <div class="p-5">
                <dt class="text-xs font-semibold text-slate-600">Verifikasi Disetujui Dokter</dt>
                <dd class="font-display text-3xl font-extrabold text-emerald-800 tabular-nums mt-1">89%</dd>
            </div>
        </dl>

        {{-- Poli Traffic & Verification Breakdown --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <x-card class="lg:col-span-7 space-y-5">
                <h2 class="font-display font-bold text-lg text-ink">Poli mana yang paling padat hari ini?</h2>
                <div class="space-y-4">
                    @php
                        $poliStats = [
                            ['name' => 'Poli Umum', 'count' => 26, 'pct' => 85, 'color' => 'bg-primary-800'],
                            ['name' => 'Poli Anak', 'count' => 16, 'pct' => 58, 'color' => 'bg-emerald-700'],
                            ['name' => 'Poli Gigi & Mulut', 'count' => 12, 'pct' => 45, 'color' => 'bg-sky-700'],
                            ['name' => 'Poli Penyakit Dalam', 'count' => 10, 'pct' => 38, 'color' => 'bg-amber-600'],
                        ];
                    @endphp
                    @foreach($poliStats as $ps)
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-sm">
                                <span class="font-semibold text-ink">{{ $ps['name'] }}</span>
                                <span class="font-bold text-ink tabular-nums">{{ $ps['count'] }} pasien</span>
                            </div>
                            <div class="h-3 rounded bg-stone-soft overflow-hidden border border-[#DDD6CA]">
                                <div class="h-full {{ $ps['color'] }}" style="width: {{ $ps['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <x-card class="lg:col-span-5 space-y-4">
                <h2 class="font-display font-bold text-lg text-ink">Keputusan Verifikasi Dokter</h2>
                <div class="divide-y divide-[#EAE5DC] text-sm">
                    <div class="py-3 flex items-center justify-between">
                        <span class="font-medium text-ink">Disetujui (Nomor Terbit)</span>
                        <span class="font-display font-bold text-lg text-emerald-800 tabular-nums">57</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="font-medium text-ink">Diminta Info Tambahan</span>
                        <span class="font-display font-bold text-lg text-amber-800 tabular-nums">4</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="font-medium text-ink">Diarahkan ke IGD</span>
                        <span class="font-display font-bold text-lg text-rose-800 tabular-nums">3</span>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.app>

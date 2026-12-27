<x-layouts.app title="Dashboard Pasien" role="pasien">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Antrean &amp; Status Kunjungan</h1>
                <p class="text-sm text-slate-700 mt-1">{{ $patient?->name ?? auth()->user()?->name ?? 'Pasien' }} | No. Rekam Medis: <strong class="text-ink">{{ $patient ? 'RM-' . str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT) : '-' }}</strong></p>
            </div>
            <x-button href="{{ url('/pasien/daftar-antrean') }}">Daftar Antrean Baru</x-button>
        </div>

        {{-- State Switcher (R-27) --}}
        <div class="bg-stone-soft border border-[#D4CEC2] rounded-lg px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-semibold text-slate-700">Simulasi Kondisi Tampilan (R-27):</span>
            <div class="flex flex-wrap gap-1.5" role="group" aria-label="Pilih kondisi tampilan antrean">
                <button type="button" data-view-state="normal" class="px-3 min-h-[34px] rounded text-xs font-semibold bg-primary-800 text-white">Ada Antrean</button>
                <button type="button" data-view-state="loading" class="px-3 min-h-[34px] rounded text-xs font-semibold bg-white text-ink border border-[#C8C1B4]">Memuat</button>
                <button type="button" data-view-state="empty" class="px-3 min-h-[34px] rounded text-xs font-semibold bg-white text-ink border border-[#C8C1B4]">Kosong</button>
                <button type="button" data-view-state="error" class="px-3 min-h-[34px] rounded text-xs font-semibold bg-white text-ink border border-[#C8C1B4]">Error</button>
            </div>
        </div>

        {{-- State 1: Digital Queue Ticket Centerpiece --}}
        <div id="state-normal" class="space-y-6">
            <div class="bg-white rounded-xl border border-[#C8C1B4] overflow-hidden">
                {{-- Top Cream Ticket Header --}}
                <div class="bg-stone-soft border-b border-[#E0D7C6] px-6 py-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs text-primary-800 font-semibold">Tiket Antrean Terverifikasi Dokter</div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-ink mt-0.5">Poli Penyakit Dalam</h2>
                        <p class="text-sm text-slate-700">Rakan Danendra Darmawan (NRP: 152025099) | 13.00 - 18.00 WIB</p>
                    </div>
                    <div class="bg-white border border-[#D4CEC2] text-ink px-5 py-3 rounded-lg text-center min-w-[120px]">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Nomor Anda</div>
                        <div class="font-display text-3xl sm:text-4xl font-extrabold text-primary-700 tabular-nums">D-007</div>
                    </div>
                </div>

                {{-- Dashed Ticket Tear Line --}}
                <div class="border-b border-dashed border-[#C8C1B4] px-6 py-4 bg-paper flex flex-wrap items-center justify-between gap-4 text-sm">
                    <div>
                        <span class="text-slate-600">Sedang dilayani sekarang:</span>
                        <strong class="font-display text-lg text-ink tabular-nums ml-1">D-004</strong>
                    </div>
                    <div>
                        <span class="text-slate-600">Perkiraan waktu tunggu:</span>
                        <strong class="text-primary-800 ml-1">~25 menit</strong>
                    </div>
                </div>

                {{-- Progress Steps --}}
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                        <div class="p-2.5 rounded-md bg-emerald-50 border border-emerald-300 text-emerald-900 font-semibold">1. Keluhan Terkirim</div>
                        <div class="p-2.5 rounded-md bg-emerald-50 border border-emerald-300 text-emerald-900 font-semibold">2. Disetujui Dokter</div>
                        <div class="p-2.5 rounded-md bg-primary-800 text-white font-semibold">3. Menunggu Panggilan</div>
                        <div class="p-2.5 rounded-md bg-stone-soft text-slate-600 font-medium border border-[#D4CEC2]">4. Selesai</div>
                    </div>

                    <div class="pt-2 border-t border-[#EAE5DC] space-y-2">
                        <div class="text-xs font-bold text-slate-600">Catatan Terbaru</div>
                        <p class="text-sm text-ink">
                            <strong>10 menit lalu:</strong> Rakan Danendra Darmawan (NRP: 152025099) menyetujui pendaftaran Anda dan menerbitkan nomor antrean <strong>D-007</strong>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Kunjungan Terakhir --}}
            <div class="bg-white rounded-xl border border-[#DDD6CA] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-lg font-bold text-ink">Kunjungan Terakhir</h2>
                    <a href="{{ url('/pasien/riwayat') }}" class="text-sm font-semibold text-primary-800 hover:underline">Lihat semua riwayat</a>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3 border-t border-[#EAE5DC] text-sm">
                    <div>
                        <div class="font-semibold text-ink">02 Des 2026 | Poli Umum (Reza Adithya Wijaya — NRP: 152025054)</div>
                        <div class="text-slate-600 mt-0.5">Diagnosis: Faringitis Akut / ISPA Ringan</div>
                    </div>
                    <a href="{{ url('/pasien/riwayat') }}" class="font-semibold text-primary-800 hover:underline shrink-0">Detail &amp; Cetak</a>
                </div>
            </div>
        </div>

        {{-- State 2: Loading --}}
        <div id="state-loading" class="hidden">
            <x-card>
                <p class="text-xs font-semibold text-slate-600 mb-4">Sedang memuat status antrean Anda...</p>
                <x-skeleton :lines="4" label="Memuat status antrean pasien" />
            </x-card>
        </div>

        {{-- State 3: Empty --}}
        <div id="state-empty" class="hidden">
            <x-card class="text-center py-12 space-y-3">
                <h2 class="font-display text-xl font-bold text-ink">Belum ada antrean aktif hari ini</h2>
                <p class="text-sm text-slate-700 max-w-md mx-auto">Anda belum mendaftarkan kunjungan untuk hari ini. Pilih poli dan isi keluhan untuk mendapatkan nomor antrean.</p>
                <div class="pt-2">
                    <x-button href="{{ url('/pasien/daftar-antrean') }}">Daftar Antrean Sekarang</x-button>
                </div>
            </x-card>
        </div>

        {{-- State 4: Error --}}
        <div id="state-error" class="hidden">
            <x-card class="border-rose-300 bg-rose-50/60 space-y-3">
                <h2 class="font-display text-lg font-bold text-rose-900">Gagal memuat status antrean</h2>
                <p class="text-sm text-rose-800">Koneksi ke server antrean klinik terputus. Periksa jaringan Anda lalu coba muat ulang.</p>
                <div>
                    <x-button type="button" variant="danger" size="sm" onclick="setViewState('normal')">Coba Muat Ulang</x-button>
                </div>
            </x-card>
        </div>
    </div>

    <script>
        function setViewState(state) {
            ['normal', 'loading', 'empty', 'error'].forEach((s) => {
                document.getElementById('state-' + s).classList.toggle('hidden', s !== state);
            });
            document.querySelectorAll('[data-view-state]').forEach((b) => {
                const active = b.getAttribute('data-view-state') === state;
                b.classList.toggle('bg-primary-800', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('bg-white', !active);
                b.classList.toggle('text-ink', !active);
                b.classList.toggle('border', !active);
                b.classList.toggle('border-[#C8C1B4]', !active);
            });
        }
        document.querySelectorAll('[data-view-state]').forEach((btn) => {
            btn.addEventListener('click', () => setViewState(btn.getAttribute('data-view-state')));
        });
    </script>
</x-layouts.app>

<x-layouts.app title="Layar Ruang Tunggu" role="guest" :hideNavbar="true" :hideFooter="true">
    <div class="min-h-screen bg-[#0B1413] text-white flex flex-col justify-between p-5 sm:p-8">
        {{-- Header --}}
        <header class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-primary-800/80">
            <div class="flex items-center gap-4">
                <span class="w-11 h-11 rounded-md bg-primary-700 text-white flex items-center justify-center font-display font-extrabold text-2xl" aria-hidden="true">+</span>
                <div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold">Klinik Rumah Sakti R4</h1>
                    <p class="text-sm text-primary-200">Layar Informasi Antrean Ruang Tunggu</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right">
                    <div id="live-clock" class="font-display text-2xl sm:text-3xl font-bold tabular-nums text-white">--:--:--</div>
                    <div class="text-xs text-slate-300">Rabu, 16 Desember 2026</div>
                </div>
                <a href="{{ url('/') }}" class="px-4 min-h-[44px] inline-flex items-center rounded-md bg-primary-800 hover:bg-primary-700 text-sm font-semibold text-white border border-primary-600 transition-colors">
                    Kembali
                </a>
            </div>
        </header>

        {{-- Display Grid --}}
        <section class="my-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 flex-1 items-stretch">
            @php
                $displays = [
                    ['poli' => 'Poli Umum', 'ruang' => 'Ruang 1', 'dokter' => 'dr. Bagus Santoso', 'current' => 'A-014', 'next' => ['A-015', 'A-016'], 'status' => 'Sedang Dipanggil', 'highlight' => true],
                    ['poli' => 'Poli Gigi & Mulut', 'ruang' => 'Ruang 2', 'dokter' => 'drg. Sari Wulandari', 'current' => 'B-006', 'next' => ['B-007', 'B-008'], 'status' => 'Sedang Dilayani', 'highlight' => false],
                    ['poli' => 'Poli Anak', 'ruang' => 'Ruang 3', 'dokter' => 'dr. Maya Putri, Sp.A', 'current' => 'C-009', 'next' => ['C-010', 'C-011'], 'status' => 'Sedang Dipanggil', 'highlight' => true],
                    ['poli' => 'Penyakit Dalam', 'ruang' => 'Ruang 4', 'dokter' => 'dr. Nadira Kusuma, Sp.PD', 'current' => 'D-004', 'next' => ['D-005', 'D-006'], 'status' => 'Sedang Dilayani', 'highlight' => false],
                ];
            @endphp

            @foreach($displays as $d)
                <div class="rounded-lg p-6 flex flex-col justify-between border {{ $d['highlight'] ? 'bg-primary-900 border-primary-200' : 'bg-[#111E1C] border-primary-800' }}">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded text-xs font-bold {{ $d['highlight'] ? 'bg-white text-primary-900' : 'bg-primary-800 text-primary-100' }}">
                                {{ $d['ruang'] }}
                            </span>
                            <span class="text-xs font-semibold {{ $d['highlight'] ? 'text-amber-300' : 'text-slate-300' }}">
                                {{ $d['status'] }}
                            </span>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white mt-4">{{ $d['poli'] }}</h2>
                        <p class="text-xs text-slate-300">{{ $d['dokter'] }}</p>
                    </div>

                    <div class="my-8 text-center py-6 rounded-md bg-[#08100F] border border-primary-800">
                        <div class="text-xs text-slate-300 mb-1">Nomor Antrean</div>
                        <div class="font-display text-5xl sm:text-6xl font-extrabold tabular-nums text-white">
                            {{ $d['current'] }}
                        </div>
                    </div>

                    <div class="pt-4 border-t border-primary-800 flex items-center justify-between text-xs">
                        <span class="text-slate-300">Berikutnya:</span>
                        <div class="flex gap-2">
                            @foreach($d['next'] as $n)
                                <span class="px-2.5 py-1 rounded bg-primary-800 font-semibold text-white tabular-nums">{{ $n }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Bottom Bar --}}
        <footer class="rounded-lg bg-[#111E1C] border border-primary-800 px-5 py-3.5 flex flex-wrap items-center justify-between gap-4 text-sm">
            <p class="text-slate-200">
                <span class="font-bold text-amber-300 mr-2">Info Klinik:</span>
                Harap menyiapkan kartu identitas saat memasuki ruang pemeriksaan. Kondisi darurat segera menuju IGD.
            </p>
            <span class="text-xs text-slate-400">Klinik Rumah Sakti R4</span>
        </footer>
    </div>

    <script>
        function updateClock() {
            const el = document.getElementById('live-clock');
            if (!el) return;
            el.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</x-layouts.app>

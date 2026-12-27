<x-layouts.app title="Layar Ruang Tunggu" role="guest" :hideNavbar="true" :hideFooter="true">
    <div class="min-h-screen bg-white text-ink flex flex-col justify-between py-8 sm:py-12 px-6 sm:px-12 lg:px-16">
        <div class="w-full flex-1 flex flex-col justify-between gap-8">
            {{-- Header --}}
            <header class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-primary-800">Klinik Rumah Sakti R4</h1>
                    <p class="text-sm text-slate-600 mt-1">Antrean ruang tunggu</p>
                </div>

                <div class="text-right">
                    <div id="live-clock" class="font-display text-2xl sm:text-3xl font-bold tabular-nums text-ink">--.--</div>
                    <div id="live-date" class="text-xs sm:text-sm text-slate-600 mt-1"></div>
                </div>
            </header>

            {{-- Tabel Antrean --}}
            <section class="overflow-x-auto my-auto">
                @php
                    $displays = [
                        ['poli' => 'Poli Umum', 'ruang' => '1', 'dokter' => 'Reza Adithya Wijaya (NRP: 152025054)', 'current' => 'A-014', 'next' => ['A-015', 'A-016'], 'status' => 'Silakan masuk', 'highlight' => true],
                        ['poli' => 'Poli Gigi & Mulut', 'ruang' => '2', 'dokter' => 'Nurizki (NRP: 152025035)', 'current' => 'B-006', 'next' => ['B-007', 'B-008'], 'status' => 'Sedang dilayani', 'highlight' => false],
                        ['poli' => 'Poli Anak', 'ruang' => '3', 'dokter' => 'Rexa Nafis Pragata (NRP: 152025055)', 'current' => 'C-009', 'next' => ['C-010', 'C-011'], 'status' => 'Silakan masuk', 'highlight' => true],
                        ['poli' => 'Penyakit Dalam', 'ruang' => '4', 'dokter' => 'Rakan Danendra Darmawan (NRP: 152025099)', 'current' => 'D-004', 'next' => ['D-005', 'D-006'], 'status' => 'Sedang dilayani', 'highlight' => false],
                    ];
                @endphp

                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="border-b border-slate-300 text-xs font-medium text-slate-500">
                            <th class="py-3 pl-4 pr-3 w-20">Ruang</th>
                            <th class="py-3 px-4">Poli</th>
                            <th class="py-3 px-4">Nomor</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 pl-4 pr-4">Berikutnya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 border-b border-slate-200">
                        @foreach($displays as $d)
                            <tr class="{{ $d['highlight'] ? 'bg-primary-50/75' : 'bg-white' }}">
                                <td class="py-5 pl-4 pr-3 font-display text-2xl font-bold text-ink tabular-nums align-middle">
                                    {{ $d['ruang'] }}
                                </td>
                                <td class="py-5 px-4 align-middle">
                                    <div class="font-display text-base sm:text-lg font-bold text-ink leading-snug">{{ $d['poli'] }}</div>
                                    <div class="text-xs text-slate-600 mt-0.5">{{ $d['dokter'] }}</div>
                                </td>
                                <td class="py-5 px-4 font-display text-4xl sm:text-5xl font-extrabold tabular-nums tracking-tight align-middle {{ $d['highlight'] ? 'text-primary-800' : 'text-ink' }}">
                                    {{ $d['current'] }}
                                </td>
                                <td class="py-5 px-4 text-sm align-middle {{ $d['highlight'] ? 'font-semibold text-primary-800' : 'text-slate-600' }}">
                                    {{ $d['status'] }}
                                </td>
                                <td class="py-5 pl-4 pr-4 align-middle">
                                    <div class="flex items-center gap-4 text-sm font-medium text-ink tabular-nums">
                                        @foreach($d['next'] as $n)
                                            <span>{{ $n }}</span>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            {{-- Footer --}}
            <footer class="flex flex-wrap items-center justify-between gap-4 pt-2 text-xs sm:text-sm">
                <p class="text-slate-600">
                    Siapkan kartu identitas sebelum masuk ruang pemeriksaan.
                </p>
                <p class="font-semibold text-accent-700">
                    Darurat? Segera menuju IGD.
                </p>
            </footer>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const clockEl = document.getElementById('live-clock');
            const dateEl = document.getElementById('live-date');
            if (clockEl) {
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                clockEl.textContent = `${hh}.${mm}`;
            }
            if (dateEl) {
                dateEl.textContent = now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            }
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</x-layouts.app>

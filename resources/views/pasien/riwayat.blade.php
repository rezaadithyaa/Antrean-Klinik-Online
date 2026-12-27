<x-layouts.app title="Riwayat Kunjungan & Rekam Medis" role="pasien">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Riwayat Kunjungan &amp; Rekam Medis</h1>
                <p class="text-sm text-slate-700 mt-1">Ringkasan hasil pemeriksaan, diagnosis dokter, dan resep obat Anda.</p>
            </div>
            <x-button onclick="window.print()" variant="outline">Cetak Ringkasan Kunjungan</x-button>
        </div>

        <div class="space-y-5">
            @php
                $histories = [
                    [
                        'id' => 'RM-0912',
                        'date' => '02 Desember 2026',
                        'poli' => 'Poli Umum',
                        'dokter' => 'Reza Adithya Wijaya (NRP: 152025054)',
                        'keluhan' => 'Demam 38.2 C, batuk kering, nyeri tenggorokan selama 3 hari.',
                        'pemeriksaan' => 'TD: 118/78 mmHg, Suhu: 38.0 C, Faring tampak hiperemis ringan.',
                        'diagnosis' => 'Faringitis Akut / ISPA Ringan',
                        'catatan' => 'Perbanyak minum air hangat, istirahat cukup, kontrol kembali jika demam lebih dari 3 hari.',
                        'resep' => ['Paracetamol 500mg (3x1 sesudah makan)', 'Vitamin C 500mg (1x1 pagi)'],
                    ],
                    [
                        'id' => 'RM-0745',
                        'date' => '14 Oktober 2026',
                        'poli' => 'Poli Gigi & Mulut',
                        'dokter' => 'Nurizki (NRP: 152025035)',
                        'keluhan' => 'Nyeri gigi geraham bawah kanan saat mengunyah.',
                        'pemeriksaan' => 'Karies media pada gigi 46, perkusi negatif.',
                        'diagnosis' => 'Karies Dentis (Gigi 46)',
                        'catatan' => 'Dilakukan penambalan komposit. Hindari makanan keras selama 24 jam.',
                        'resep' => ['Asam Mefenamat 500mg (bila nyeri, maksimal 3x1)'],
                    ],
                ];
            @endphp

            @foreach($histories as $item)
                <x-card class="print-card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#EAE5DC]">
                        <div>
                            <div class="text-xs font-semibold text-primary-800">{{ $item['id'] }} | {{ $item['date'] }}</div>
                            <h2 class="font-display text-lg font-bold text-ink mt-0.5">{{ $item['poli'] }} ({{ $item['dokter'] }})</h2>
                        </div>
                        <x-badge variant="success">Selesai Diperiksa</x-badge>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="space-y-2.5">
                            <div>
                                <span class="text-xs font-semibold text-slate-600 block">Keluhan Awal</span>
                                <p class="text-slate-800">{{ $item['keluhan'] }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-slate-600 block">Hasil Pemeriksaan</span>
                                <p class="text-slate-800">{{ $item['pemeriksaan'] }}</p>
                            </div>
                        </div>
                        <div class="space-y-2.5">
                            <div>
                                <span class="text-xs font-semibold text-slate-600 block">Diagnosis Dokter</span>
                                <p class="font-semibold text-ink">{{ $item['diagnosis'] }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-slate-600 block">Catatan Dokter</span>
                                <p class="text-slate-800">{{ $item['catatan'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-md bg-paper border border-[#DDD8CE]">
                        <span class="text-xs font-semibold text-slate-700 block mb-1.5">Resep Obat</span>
                        <ul class="list-disc pl-5 text-sm text-ink space-y-0.5">
                            @foreach($item['resep'] as $r)
                                <li>{{ $r }}</li>
                            @endforeach
                        </ul>
                    </div>
                </x-card>
            @endforeach
        </div>
    </div>
</x-layouts.app>

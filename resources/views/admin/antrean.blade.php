<x-layouts.app title="Kelola Antrean & Resep" role="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6" data-tab-group>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Kontrol Antrean &amp; Penyerahan Obat</h1>
                <p class="text-sm text-slate-700 mt-1">Panggil, lewati, atau selesaikan antrean pasien serta serahkan resep obat dari inventory.</p>
            </div>
            <x-button href="{{ url('/ruang-tunggu') }}" variant="outline">Buka Layar Ruang Tunggu</x-button>
        </div>

        <div class="flex gap-2" role="tablist">
            <button type="button" role="tab" aria-selected="true" data-tab-target="antrean" class="px-4 min-h-[44px] rounded-md text-sm font-semibold bg-primary-700 text-white">Panggilan Antrean</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="resep" class="px-4 min-h-[44px] rounded-md text-sm font-semibold text-slate-700 hover:bg-stone-soft">Penyerahan Resep Obat</button>
        </div>

        {{-- Panel Antrean --}}
        <x-card padding="p-0" data-tab-panel="antrean" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Nomor</th>
                            <th class="py-3.5 px-5">Pasien</th>
                            <th class="py-3.5 px-5">Poli &amp; Dokter</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Kontrol Panggilan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE5DC]">
                        @php
                            $queues = [
                                ['id' => 'q1', 'no' => 'A-014', 'pasien' => 'Siti Aminah', 'poli' => 'Poli Umum | Reza Adithya Wijaya (NRP: 152025054)', 'status' => 'Dipanggil', 'var' => 'primary'],
                                ['id' => 'q2', 'no' => 'A-015', 'pasien' => 'Dani Pratama', 'poli' => 'Poli Umum | Reza Adithya Wijaya (NRP: 152025054)', 'status' => 'Menunggu', 'var' => 'warning'],
                                ['id' => 'q3', 'no' => 'D-007', 'pasien' => 'Aulia Rahman', 'poli' => 'Penyakit Dalam | Rakan Danendra Darmawan (NRP: 152025099)', 'status' => 'Menunggu', 'var' => 'warning'],
                            ];
                        @endphp
                        @foreach($queues as $q)
                            <tr class="hover:bg-paper">
                                <td class="py-4 px-5 font-display font-bold text-base text-primary-800 tabular-nums">{{ $q['no'] }}</td>
                                <td class="py-4 px-5 font-semibold text-ink">{{ $q['pasien'] }}</td>
                                <td class="py-4 px-5 text-slate-700">{{ $q['poli'] }}</td>
                                <td class="py-4 px-5">
                                    <span id="status-{{ $q['id'] }}" class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-stone-soft text-ink border-[#D4CEC2]">
                                        {{ $q['status'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-right space-x-1.5 whitespace-nowrap">
                                    <x-button size="sm" onclick="updateQueueStatus('{{ $q['id'] }}', 'Dipanggil', 'bg-primary-50 text-primary-800 border-primary-200')">Panggil</x-button>
                                    <x-button size="sm" variant="outline" onclick="updateQueueStatus('{{ $q['id'] }}', 'Terlewati', 'bg-amber-50 text-amber-900 border-amber-300')">Lewati</x-button>
                                    <x-button size="sm" variant="secondary" onclick="updateQueueStatus('{{ $q['id'] }}', 'Selesai', 'bg-emerald-50 text-emerald-800 border-emerald-300')">Selesai</x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        {{-- Panel Penyerahan Resep --}}
        <x-card padding="p-0" data-tab-panel="resep" class="hidden overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Pasien</th>
                            <th class="py-3.5 px-5">Dokter Peresep</th>
                            <th class="py-3.5 px-5">Daftar Obat</th>
                            <th class="py-3.5 px-5">Stok Tersisa</th>
                            <th class="py-3.5 px-5 text-right">Aksi Farmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE5DC]">
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Budi Santoso (D-004)</td>
                            <td class="py-4 px-5 text-slate-700">Rakan Danendra Darmawan (NRP: 152025099)</td>
                            <td class="py-4 px-5 text-slate-800">Amlodipine 5mg (14 tablet)</td>
                            <td id="rx-stock" class="py-4 px-5 font-semibold text-ink tabular-nums">140 tablet</td>
                            <td class="py-4 px-5 text-right">
                                <x-button id="rx-handover-btn" size="sm" onclick="handoverMedicine(this)">
                                    Serahkan Obat &amp; Kurangi Stok
                                </x-button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <script>
        function updateQueueStatus(id, label, classes) {
            const el = document.getElementById('status-' + id);
            if (!el) return;
            el.textContent = label;
            el.className = 'inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border ' + classes;
        }

        function handoverMedicine(btn) {
            document.getElementById('rx-stock').textContent = '126 tablet';
            btn.textContent = 'Obat Sudah Diserahkan';
            btn.disabled = true;
            showToast('Obat diserahkan. Stok Amlodipine 5mg berkurang 14 tablet.', 'success');
        }
    </script>
</x-layouts.app>

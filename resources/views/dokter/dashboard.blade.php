<x-layouts.app title="Dashboard Dokter" role="dokter">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Kotak Verifikasi Keluhan</h1>
                <p class="text-sm text-slate-700 mt-1">Rakan Danendra Darmawan (NRP: 152025099) | Poli Penyakit Dalam | <span id="triage-remaining" class="font-semibold text-accent-700">2 menunggu verifikasi</span></p>
            </div>
            <x-button href="{{ url('/dokter/pemeriksaan') }}">Buka Ruang Pemeriksaan</x-button>
        </div>

        {{-- Two-Pane Split Triage Inbox --}}
        @php
            $requests = [
                [
                    'id' => 'req-1',
                    'nama' => 'Rina Kartika (34 th)',
                    'rm' => 'RM-20260188',
                    'keparahan' => 'Sedang',
                    'var' => 'warning',
                    'keluhan' => 'Nyeri ulu hati disertai mual sejak kemarin malam, belum membaik setelah minum antasida.',
                    'durasi' => '2 hari',
                    'alergi' => 'Alergi Sulfa',
                    'riwayat' => 'Maag kronis',
                    'obat' => 'Antasida sirup',
                ],
                [
                    'id' => 'req-2',
                    'nama' => 'Hendra Wijaya (58 th)',
                    'rm' => 'RM-20250911',
                    'keparahan' => 'Berat',
                    'var' => 'danger',
                    'keluhan' => 'Nyeri dada kiri menjalar ke lengan dan sesak napas ringan sejak 1 jam yang lalu.',
                    'durasi' => '1 jam',
                    'alergi' => 'Tidak ada',
                    'riwayat' => 'Hipertensi, Diabetes Tipe 2',
                    'obat' => 'Metformin 500mg, Amlodipine 5mg',
                ],
            ];
        @endphp

        <div id="triage-workspace" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left List --}}
            <div class="lg:col-span-5 bg-white rounded-xl border border-[#DDD6CA] divide-y divide-[#EAE5DC] overflow-hidden" role="listbox" aria-label="Daftar pasien menunggu verifikasi">
                @foreach($requests as $idx => $req)
                    <button type="button" role="option" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            data-triage-item="{{ $req['id'] }}"
                            data-nama="{{ $req['nama'] }}"
                            data-rm="{{ $req['rm'] }}"
                            data-keparahan="{{ $req['keparahan'] }}"
                            data-keluhan="{{ $req['keluhan'] }}"
                            data-durasi="{{ $req['durasi'] }}"
                            data-alergi="{{ $req['alergi'] }}"
                            data-riwayat="{{ $req['riwayat'] }}"
                            data-obat="{{ $req['obat'] }}"
                            class="w-full text-left p-4 transition-colors {{ $idx === 0 ? 'bg-primary-50 border-l-4 border-primary-800' : 'hover:bg-paper' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-display font-bold text-base text-ink">{{ $req['nama'] }}</span>
                            <x-badge :variant="$req['var']">{{ $req['keparahan'] }}</x-badge>
                        </div>
                        <div class="text-xs text-slate-600 mt-0.5">{{ $req['rm'] }} | {{ $req['durasi'] }}</div>
                        <p class="text-xs text-slate-700 mt-2 line-clamp-2">{{ $req['keluhan'] }}</p>
                    </button>
                @endforeach
            </div>

            {{-- Right Clinical Detail & Action Bar --}}
            <div class="lg:col-span-7 bg-white rounded-xl border border-[#C8C1B4] p-6 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#EAE5DC]">
                    <div>
                        <div id="detail-rm" class="text-xs font-semibold text-primary-800">RM-20260188 | Durasi: 2 hari</div>
                        <h2 id="detail-nama" class="font-display text-2xl font-bold text-ink mt-0.5">Rina Kartika (34 th)</h2>
                    </div>
                    <span id="detail-keparahan" class="px-2.5 py-1 rounded text-xs font-semibold border bg-amber-50 text-amber-900 border-amber-300">
                        Tingkat: Sedang
                    </span>
                </div>

                <div class="space-y-1.5">
                    <div class="text-xs font-semibold text-slate-600">Keluhan Utama Pasien</div>
                    <p id="detail-keluhan" class="text-sm text-ink bg-paper p-4 rounded-lg border border-[#DDD8CE] leading-relaxed">
                        Nyeri ulu hati disertai mual sejak kemarin malam, belum membaik setelah minum antasida.
                    </p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200">
                        <dt class="font-semibold text-rose-900">Alergi</dt>
                        <dd id="detail-alergi" class="text-rose-950 mt-1 font-medium">Alergi Sulfa</dd>
                    </div>
                    <div class="p-3 rounded-lg bg-stone-soft border border-[#D4CEC2]">
                        <dt class="font-semibold text-slate-800">Riwayat Penyakit</dt>
                        <dd id="detail-riwayat" class="text-ink mt-1 font-medium">Maag kronis</dd>
                    </div>
                    <div class="p-3 rounded-lg bg-stone-soft border border-[#D4CEC2]">
                        <dt class="font-semibold text-slate-800">Obat Diminum</dt>
                        <dd id="detail-obat" class="text-ink mt-1 font-medium">Antasida sirup</dd>
                    </div>
                </dl>

                <div class="pt-4 border-t border-[#EAE5DC] flex flex-wrap gap-2.5">
                    <x-button onclick="resolveActiveTriage('Disetujui. Nomor antrean pasien diterbitkan.', 'success')">
                        Setujui &amp; Terbitkan Nomor
                    </x-button>
                    <x-button variant="outline" data-modal-open="modal-info-tambahan">
                        Minta Info Tambahan
                    </x-button>
                    <x-button variant="danger" onclick="resolveActiveTriage('Pasien diarahkan segera ke IGD.', 'danger')">
                        Arahkan ke IGD
                    </x-button>
                </div>
            </div>
        </div>

        {{-- Empty State --}}
        <div id="triage-empty" class="hidden bg-white rounded-xl border border-[#DDD6CA] p-10 text-center space-y-2">
            <h2 class="font-display text-xl font-bold text-ink">Semua keluhan masuk telah diverifikasi</h2>
            <p class="text-sm text-slate-700">Belum ada formulir keluhan baru yang menunggu tinjauan dokter.</p>
        </div>
    </div>

    <x-modal id="modal-info-tambahan" title="Minta Informasi Tambahan ke Pasien">
        <form id="info-tambahan-form" class="space-y-4">
            <x-input label="Pesan untuk Pasien" name="note" type="textarea" rows="3" placeholder="Tuliskan informasi tambahan yang dibutuhkan..." required></x-input>
            <div class="flex justify-end gap-2">
                <x-button type="button" variant="outline" data-modal-close>Batal</x-button>
                <x-button type="submit">Kirim Permintaan</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        let activeId = 'req-1';

        function selectTriageItem(btn) {
            if (!btn) return;
            activeId = btn.getAttribute('data-triage-item');
            document.querySelectorAll('[data-triage-item]').forEach((b) => {
                b.classList.remove('bg-primary-50', 'border-l-4', 'border-primary-800');
                b.classList.add('hover:bg-paper');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('bg-primary-50', 'border-l-4', 'border-primary-800');
            btn.classList.remove('hover:bg-paper');
            btn.setAttribute('aria-selected', 'true');

            document.getElementById('detail-nama').textContent = btn.getAttribute('data-nama');
            document.getElementById('detail-rm').textContent = btn.getAttribute('data-rm') + ' | Durasi: ' + btn.getAttribute('data-durasi');
            document.getElementById('detail-keparahan').textContent = 'Tingkat: ' + btn.getAttribute('data-keparahan');
            document.getElementById('detail-keluhan').textContent = btn.getAttribute('data-keluhan');
            document.getElementById('detail-alergi').textContent = btn.getAttribute('data-alergi');
            document.getElementById('detail-riwayat').textContent = btn.getAttribute('data-riwayat');
            document.getElementById('detail-obat').textContent = btn.getAttribute('data-obat');
        }

        document.querySelectorAll('[data-triage-item]').forEach((btn) => {
            btn.addEventListener('click', () => selectTriageItem(btn));
        });

        window.resolveActiveTriage = function (msg, type) {
            const current = document.querySelector(`[data-triage-item="${activeId}"]`);
            if (current) current.remove();
            showToast(msg, type);

            const remaining = document.querySelectorAll('[data-triage-item]');
            document.getElementById('triage-remaining').textContent = remaining.length + ' menunggu verifikasi';
            if (remaining.length > 0) {
                selectTriageItem(remaining[0]);
            } else {
                document.getElementById('triage-workspace').classList.add('hidden');
                document.getElementById('triage-empty').classList.remove('hidden');
            }
        };

        document.getElementById('info-tambahan-form').addEventListener('submit', function (e) {
            e.preventDefault();
            window.closeModalById('modal-info-tambahan');
            this.reset();
            window.resolveActiveTriage('Permintaan info tambahan dikirim ke pasien.', 'info');
        });
    </script>
</x-layouts.app>

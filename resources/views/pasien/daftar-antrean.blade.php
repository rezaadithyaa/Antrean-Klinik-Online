<x-layouts.app title="Daftar Antrean & Keluhan" role="pasien">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Pilih Poli, Jadwal &amp; Isi Keluhan</h1>
            <p class="text-sm text-slate-700 mt-1">Dokter akan meninjau formulir keluhan Anda sebelum menerbitkan nomor antrean.</p>
        </div>

        <form id="queue-form" class="space-y-6">
            {{-- 1. Pilih Poli & Jadwal --}}
            <x-card class="space-y-4">
                <h2 class="font-display text-lg font-bold text-ink">1. Pilih Poli &amp; Jadwal Dokter</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @php
                        $slots = [
                            ['id' => 'slot1', 'poli' => 'Poli Umum', 'dokter' => 'Reza Adithya Wijaya (NRP: 152025054)', 'waktu' => 'Hari ini, 08.00 - 14.00 WIB', 'kuota' => 'Sisa 6 kuota', 'checked' => true],
                            ['id' => 'slot2', 'poli' => 'Poli Gigi & Mulut', 'dokter' => 'Nurizki (NRP: 152025035)', 'waktu' => 'Hari ini, 09.00 - 15.00 WIB', 'kuota' => 'Sisa 4 kuota', 'checked' => false],
                            ['id' => 'slot3', 'poli' => 'Poli Anak', 'dokter' => 'Rexa Nafis Pragata (NRP: 152025055)', 'waktu' => 'Besok, 08.30 - 13.30 WIB', 'kuota' => 'Sisa 8 kuota', 'checked' => false],
                            ['id' => 'slot4', 'poli' => 'Poli Penyakit Dalam', 'dokter' => 'Rakan Danendra Darmawan (NRP: 152025099)', 'waktu' => 'Hari ini, 13.00 - 18.00 WIB', 'kuota' => 'Sisa 3 kuota', 'checked' => false],
                        ];
                    @endphp
                    @foreach($slots as $slot)
                        <label for="{{ $slot['id'] }}" class="flex items-start gap-3.5 p-4 rounded-md border border-[#C8C1B4] hover:border-primary-700 transition-colors has-[:checked]:border-primary-700 has-[:checked]:bg-primary-50">
                            <input id="{{ $slot['id'] }}" type="radio" name="jadwal_id" value="{{ $slot['poli'] }} ({{ $slot['dokter'] }})" {{ $slot['checked'] ? 'checked' : '' }} class="mt-1 text-primary-700">
                            <span class="flex-1 block">
                                <span class="flex items-center justify-between gap-2">
                                    <span class="font-display font-bold text-sm text-ink">{{ $slot['poli'] }}</span>
                                    <x-badge variant="success">{{ $slot['kuota'] }}</x-badge>
                                </span>
                                <span class="text-xs font-medium text-slate-800 block mt-1">{{ $slot['dokter'] }}</span>
                                <span class="text-xs text-slate-600 block mt-0.5">{{ $slot['waktu'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </x-card>

            {{-- 2. Formulir Keluhan Detail --}}
            <x-card class="space-y-5">
                <h2 class="font-display text-lg font-bold text-ink">2. Formulir Keluhan &amp; Riwayat Medis</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Nomor HP Aktif" name="phone" placeholder="0812xxxxxxxx" value="0812-3456-7890" required />
                    <x-input label="Tanggal Kunjungan" name="visit_date" type="date" value="2026-12-16" required />
                </div>

                <x-input label="Keluhan Utama" name="keluhan_utama" type="textarea" rows="3" placeholder="Tuliskan keluhan utama yang Anda rasakan..." required></x-input>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Lama Keluhan" name="durasi" placeholder="Contoh: 2 hari" required />
                    <x-input label="Tingkat Keparahan" name="keparahan" type="select">
                        <option value="Ringan">Ringan (masih dapat beraktivitas)</option>
                        <option value="Sedang">Sedang (cukup mengganggu)</option>
                        <option value="Berat">Berat (butuh penanganan segera)</option>
                    </x-input>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-input label="Riwayat Penyakit Dahulu" name="riwayat_penyakit" placeholder="Kosongkan jika tidak ada" />
                    <x-input label="Alergi Obat / Makanan" name="alergi" placeholder="Kosongkan jika tidak ada" />
                    <x-input label="Obat yang Sedang Diminum" name="obat_rutin" placeholder="Kosongkan jika tidak ada" />
                </div>

                <div class="p-4 rounded-md bg-amber-50 border border-amber-300 text-xs text-amber-950 leading-relaxed">
                    <strong>Peringatan Kegawatan:</strong> Apabila Anda mengalami sesak napas berat, nyeri dada hebat, atau perdarahan aktif, segera menuju IGD tanpa menunggu verifikasi antrean online.
                </div>
            </x-card>

            <div class="flex flex-wrap items-center justify-end gap-3">
                <x-button href="{{ url('/pasien/dashboard') }}" variant="outline">Batal</x-button>
                <x-button type="submit" size="lg">Kirim untuk Verifikasi Dokter</x-button>
            </div>
        </form>

        {{-- Confirmation State after real form submit --}}
        <div id="queue-submitted" class="hidden">
            <x-card class="border-emerald-300 bg-emerald-50/40 space-y-4">
                <x-badge variant="success">Terkirim ke Dokter</x-badge>
                <h2 class="font-display text-2xl font-bold text-ink">Formulir Keluhan Berhasil Dikirim</h2>
                <p class="text-sm text-slate-800">Pendaftaran Anda pada <strong id="submitted-poli"></strong> sedang menunggu verifikasi dokter. Nomor antrean akan muncul di Dashboard Pasien setelah disetujui.</p>
                <div class="pt-2 flex gap-3">
                    <x-button href="{{ url('/pasien/dashboard') }}">Lihat Status di Dashboard</x-button>
                    <x-button type="button" variant="outline" onclick="location.reload()">Daftar Kunjungan Lain</x-button>
                </div>
            </x-card>
        </div>
    </div>

    <script>
        document.getElementById('queue-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const selected = document.querySelector('input[name="jadwal_id"]:checked');
            document.getElementById('submitted-poli').textContent = selected ? selected.value : 'Poli Klinik';
            this.classList.add('hidden');
            document.getElementById('queue-submitted').classList.remove('hidden');
        });
    </script>
</x-layouts.app>

<x-layouts.app title="Pemeriksaan & Resep Obat" role="dokter">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Pemeriksaan Pasien &amp; Resep Obat</h1>
                <p class="text-sm text-slate-700 mt-1">Rekam medis bersifat pribadi; setiap akses dicatat dan dibatasi untuk dokter dan pasien terkait.</p>
            </div>
            <div class="text-sm text-slate-700 bg-white px-4 py-2 rounded-md border border-[#DDD8CE]">
                Pasien Aktif: <strong class="text-ink">D-004 | Budi Santoso (45 th)</strong>
            </div>
        </div>

        <form id="exam-form" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 space-y-6">
                <x-card class="space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EAE5DC] pb-3">
                        <h2 class="font-display font-bold text-lg text-ink">Hasil Pemeriksaan &amp; Diagnosis</h2>
                        <x-badge variant="danger">Alergi: Penisilin</x-badge>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <x-input label="Tekanan Darah" name="bp" placeholder="120/80 mmHg" value="135/85 mmHg" />
                        <x-input label="Suhu Tubuh" name="temp" placeholder="36.5 C" value="36.8 C" />
                        <x-input label="Nadi" name="pulse" placeholder="80 x/mnt" value="82 x/mnt" />
                    </div>

                    <x-input label="Hasil Pemeriksaan Fisik" name="exam" type="textarea" rows="3" required>Pasien sadar penuh, keluhan pusing berkurang, bising usus normal.</x-input>
                    <x-input label="Diagnosis Utama" name="diagnosis" value="Hipertensi Esensial Derajat 1" required />
                    <x-input label="Catatan &amp; Anjuran untuk Pasien" name="notes" type="textarea" rows="2">Kurangi asupan garam, kontrol ulang 14 hari lagi.</x-input>
                </x-card>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <x-card class="space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EAE5DC] pb-3">
                        <h2 class="font-display font-bold text-lg text-ink">Resep Obat (Inventory)</h2>
                        <button type="button" onclick="addPrescriptionRow()" class="text-xs font-semibold text-primary-800 hover:underline min-h-[36px]">
                            + Tambah Obat
                        </button>
                    </div>

                    <div id="prescription-list" class="space-y-3">
                        <div class="p-3.5 rounded-md bg-paper border border-[#DDD8CE] space-y-3" data-rx-row>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-slate-700">Item Resep</span>
                                <button type="button" onclick="removePrescriptionRow(this)" class="text-xs font-semibold text-rose-700 hover:underline">Hapus</button>
                            </div>
                            <x-input label="Pilih Obat dari Inventory" name="obat[]" type="select">
                                <option value="amlodipine">Amlodipine 5mg (Stok: 140 tab)</option>
                                <option value="paracetamol">Paracetamol 500mg (Stok: 230 tab)</option>
                                <option value="omeprazole">Omeprazole 20mg (Stok: 18 kap, Menipis)</option>
                                <option value="vitc">Vitamin C 500mg (Stok: 95 tab)</option>
                            </x-input>
                            <div class="grid grid-cols-2 gap-3">
                                <x-input label="Aturan Pakai" name="dosis[]" value="1x1 malam" />
                                <x-input label="Jumlah" name="qty[]" type="number" value="14" min="1" />
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-slate-700 bg-primary-50 border border-primary-200 rounded-md p-3">
                        Stok inventory akan berkurang saat Admin menyerahkan obat kepada pasien.
                    </p>

                    <div class="pt-2 flex flex-col gap-2">
                        <x-button type="submit" size="lg" class="w-full">Simpan &amp; Tandai Pasien Selesai</x-button>
                        <x-button href="{{ url('/dokter/dashboard') }}" variant="outline" class="w-full">Kembali ke Antrean</x-button>
                    </div>
                </x-card>
            </div>
        </form>

        <div id="exam-done" class="hidden">
            <x-card class="border-emerald-300 bg-emerald-50/40 space-y-3">
                <x-badge variant="success">Pemeriksaan Selesai</x-badge>
                <h2 class="font-display text-xl font-bold text-ink">Rekam Medis &amp; Resep Tersimpan</h2>
                <p class="text-sm text-slate-800">Pasien <strong>D-004 (Budi Santoso)</strong> telah ditandai selesai dan resep diteruskan ke Admin Farmasi.</p>
                <div class="pt-2">
                    <x-button href="{{ url('/dokter/dashboard') }}">Kembali ke Daftar Verifikasi</x-button>
                </div>
            </x-card>
        </div>
    </div>

    <script>
        function addPrescriptionRow() {
            const list = document.getElementById('prescription-list');
            const clone = list.firstElementChild.cloneNode(true);
            list.appendChild(clone);
        }

        function removePrescriptionRow(btn) {
            const list = document.getElementById('prescription-list');
            if (list.children.length <= 1) {
                showToast('Minimal harus ada 1 baris obat pada resep.', 'warning');
                return;
            }
            btn.closest('[data-rx-row]').remove();
        }

        document.getElementById('exam-form').addEventListener('submit', function (e) {
            e.preventDefault();
            this.classList.add('hidden');
            document.getElementById('exam-done').classList.remove('hidden');
        });
    </script>
</x-layouts.app>

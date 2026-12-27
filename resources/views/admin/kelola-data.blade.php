<x-layouts.app title="Kelola Akun, Poli & Jadwal" role="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6" data-tab-group>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Kelola Akun, Poli &amp; Jadwal</h1>
                <p class="text-sm text-slate-700 mt-1">Tambah, ubah status aktif/nonaktif akun dokter dan pasien, serta atur kuota harian poli.</p>
            </div>
            <x-button data-modal-open="modal-tambah-akun">+ Tambah Akun Dokter / Admin</x-button>
        </div>

        <div class="flex gap-2" role="tablist">
            <button type="button" role="tab" aria-selected="true" data-tab-target="akun" class="px-4 min-h-[44px] rounded-md text-sm font-semibold bg-primary-700 text-white">Akun Pengguna</button>
            <button type="button" role="tab" aria-selected="false" data-tab-target="jadwal" class="px-4 min-h-[44px] rounded-md text-sm font-semibold text-slate-700 hover:bg-stone-soft">Poli &amp; Jadwal Dokter</button>
        </div>

        <x-card padding="p-0" data-tab-panel="akun" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Nama</th>
                            <th class="py-3.5 px-5">Email</th>
                            <th class="py-3.5 px-5">Peran</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="accounts-tbody" class="divide-y divide-[#EAE5DC]">
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Rakan Danendra Darmawan (NRP: 152025099)</td>
                            <td class="py-4 px-5 text-slate-700">rakan.dokter@klinik.test</td>
                            <td class="py-4 px-5"><x-badge variant="info">Dokter</x-badge></td>
                            <td class="py-4 px-5"><span data-acc-status class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300">Aktif</span></td>
                            <td class="py-4 px-5 text-right">
                                <button type="button" onclick="toggleAccountStatus(this)" class="text-xs font-semibold text-accent-700 hover:underline min-h-[36px]">Nonaktifkan</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Aulia Rahman</td>
                            <td class="py-4 px-5 text-slate-700">aulia@klinikr4.id</td>
                            <td class="py-4 px-5"><x-badge variant="neutral">Pasien</x-badge></td>
                            <td class="py-4 px-5"><span data-acc-status class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300">Aktif</span></td>
                            <td class="py-4 px-5 text-right">
                                <button type="button" onclick="toggleAccountStatus(this)" class="text-xs font-semibold text-accent-700 hover:underline min-h-[36px]">Nonaktifkan</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-card>

        <x-card padding="p-0" data-tab-panel="jadwal" class="hidden overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Poli</th>
                            <th class="py-3.5 px-5">Dokter</th>
                            <th class="py-3.5 px-5">Hari &amp; Jam</th>
                            <th class="py-3.5 px-5">Kuota Harian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE5DC]">
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Poli Umum</td>
                            <td class="py-4 px-5 text-slate-700">Reza Adithya Wijaya (NRP: 152025054)</td>
                            <td class="py-4 px-5 text-slate-700">Senin - Jumat (08.00 - 14.00)</td>
                            <td class="py-4 px-5 font-semibold tabular-nums">24 Pasien</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Poli Penyakit Dalam</td>
                            <td class="py-4 px-5 text-slate-700">Rakan Danendra Darmawan (NRP: 152025099)</td>
                            <td class="py-4 px-5 text-slate-700">Senin - Kamis (13.00 - 18.00)</td>
                            <td class="py-4 px-5 font-semibold tabular-nums">12 Pasien</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <x-modal id="modal-tambah-akun" title="Tambah Akun Dokter / Admin">
        <form id="add-account-form" class="space-y-4">
            <x-input label="Nama Lengkap" name="new_nama" placeholder="Nama lengkap dokter atau admin" required />
            <x-input label="Email" name="new_email" type="email" placeholder="nama@klinikr4.id" required />
            <x-input label="Peran Akun" name="new_role" type="select">
                <option value="Dokter">Dokter</option>
                <option value="Admin">Admin</option>
            </x-input>
            <x-input label="Kata Sandi Awal" name="new_password" type="password" placeholder="Minimal 8 karakter" required />
            <div class="flex justify-end gap-2">
                <x-button type="button" variant="outline" data-modal-close>Batal</x-button>
                <x-button type="submit">Simpan Akun</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function toggleAccountStatus(btn) {
            const row = btn.closest('tr');
            const badge = row.querySelector('[data-acc-status]');
            const isActive = badge.textContent.trim() === 'Aktif';
            if (isActive) {
                badge.textContent = 'Nonaktif';
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-rose-50 text-rose-800 border-rose-300';
                btn.textContent = 'Aktifkan';
            } else {
                badge.textContent = 'Aktif';
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300';
                btn.textContent = 'Nonaktifkan';
            }
        }

        document.getElementById('add-account-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const nama = document.getElementById('new_nama').value.trim();
            const email = document.getElementById('new_email').value.trim();
            const role = document.getElementById('new_role').value;
            if (!nama || !email) return;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-4 px-5 font-semibold text-ink">${nama}</td>
                <td class="py-4 px-5 text-slate-700">${email}</td>
                <td class="py-4 px-5"><span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-sky-50 text-sky-900 border-sky-300">${role}</span></td>
                <td class="py-4 px-5"><span data-acc-status class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300">Aktif</span></td>
                <td class="py-4 px-5 text-right"><button type="button" onclick="toggleAccountStatus(this)" class="text-xs font-semibold text-accent-700 hover:underline min-h-[36px]">Nonaktifkan</button></td>
            `;
            document.getElementById('accounts-tbody').appendChild(tr);
            window.closeModalById('modal-tambah-akun');
            this.reset();
            showToast('Akun ' + nama + ' ditambahkan.', 'success');
        });
    </script>
</x-layouts.app>

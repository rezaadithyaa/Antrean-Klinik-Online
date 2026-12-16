<x-layouts.app title="Inventory Obat" role="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Inventory Obat &amp; Farmasi</h1>
                <p class="text-sm text-slate-700 mt-1">Kelola stok masuk dan keluar serta pantau peringatan stok menipis dan kedaluwarsa.</p>
            </div>
            <x-button data-modal-open="modal-stok-obat">+ Catat Stok Masuk / Baru</x-button>
        </div>

        {{-- Filter Status Nyata --}}
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status obat">
            @foreach(['Semua', 'Aman', 'Stok Menipis', 'Hampir Kedaluwarsa'] as $idx => $st)
                <button type="button" data-inv-filter="{{ $st }}"
                        class="px-3.5 min-h-[40px] rounded-md text-xs font-semibold border transition-colors {{ $idx === 0 ? 'bg-primary-700 text-white border-primary-700' : 'bg-white text-ink border-[#C8C1B4] hover:bg-stone-soft' }}">
                    {{ $st }}
                </button>
            @endforeach
        </div>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Nama Obat</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Stok Tersedia</th>
                            <th class="py-3.5 px-5">Kedaluwarsa</th>
                            <th class="py-3.5 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody id="inventory-tbody" class="divide-y divide-[#EAE5DC]">
                        @php
                            $meds = [
                                ['name' => 'Paracetamol 500mg', 'cat' => 'Analgesik', 'stock' => '230 Tablet', 'exp' => 'Nov 2027', 'status' => 'Aman', 'var' => 'success'],
                                ['name' => 'Amlodipine 5mg', 'cat' => 'Antihipertensi', 'stock' => '140 Tablet', 'exp' => 'Agu 2027', 'status' => 'Aman', 'var' => 'success'],
                                ['name' => 'Omeprazole 20mg', 'cat' => 'Lambung', 'stock' => '18 Kapsul', 'exp' => 'Mei 2027', 'status' => 'Stok Menipis', 'var' => 'warning'],
                                ['name' => 'Amoxicillin 500mg', 'cat' => 'Antibiotik', 'stock' => '45 Kaplet', 'exp' => 'Jan 2027', 'status' => 'Hampir Kedaluwarsa', 'var' => 'danger'],
                            ];
                        @endphp
                        @foreach($meds as $m)
                            <tr data-inv-status="{{ $m['status'] }}" class="hover:bg-paper">
                                <td class="py-4 px-5 font-semibold text-ink">{{ $m['name'] }}</td>
                                <td class="py-4 px-5 text-slate-700">{{ $m['cat'] }}</td>
                                <td class="py-4 px-5 font-semibold text-ink tabular-nums">{{ $m['stock'] }}</td>
                                <td class="py-4 px-5 text-slate-700">{{ $m['exp'] }}</td>
                                <td class="py-4 px-5"><x-badge :variant="$m['var']">{{ $m['status'] }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <x-modal id="modal-stok-obat" title="Catat Stok Obat Baru / Masuk">
        <form id="add-stock-form" class="space-y-4">
            <x-input label="Nama Obat" name="med_name" placeholder="Contoh: Cetirizine 10mg" required />
            <div class="grid grid-cols-2 gap-3">
                <x-input label="Kategori" name="med_cat" placeholder="Antihistamin" required />
                <x-input label="Jumlah Stok" name="med_qty" type="number" min="1" value="50" required />
            </div>
            <x-input label="Tanggal Kedaluwarsa" name="med_exp" placeholder="Contoh: Des 2027" required />
            <div class="flex justify-end gap-2">
                <x-button type="button" variant="outline" data-modal-close>Batal</x-button>
                <x-button type="submit">Simpan ke Inventory</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        document.querySelectorAll('[data-inv-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-inv-filter');
                document.querySelectorAll('[data-inv-filter]').forEach((b) => {
                    b.classList.remove('bg-primary-700', 'text-white', 'border-primary-700');
                    b.classList.add('bg-white', 'text-ink', 'border-[#C8C1B4]');
                });
                btn.classList.add('bg-primary-700', 'text-white', 'border-primary-700');
                btn.classList.remove('bg-white', 'text-ink', 'border-[#C8C1B4]');

                document.querySelectorAll('#inventory-tbody tr').forEach((row) => {
                    const st = row.getAttribute('data-inv-status');
                    row.classList.toggle('hidden', selected !== 'Semua' && st !== selected);
                });
            });
        });

        document.getElementById('add-stock-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('med_name').value.trim();
            const cat = document.getElementById('med_cat').value.trim();
            const qty = document.getElementById('med_qty').value;
            const exp = document.getElementById('med_exp').value.trim();
            if (!name) return;

            const tr = document.createElement('tr');
            tr.setAttribute('data-inv-status', 'Aman');
            tr.className = 'hover:bg-paper';
            tr.innerHTML = `
                <td class="py-4 px-5 font-semibold text-ink">${name}</td>
                <td class="py-4 px-5 text-slate-700">${cat}</td>
                <td class="py-4 px-5 font-semibold text-ink tabular-nums">${qty} Unit</td>
                <td class="py-4 px-5 text-slate-700">${exp}</td>
                <td class="py-4 px-5"><span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300">Aman</span></td>
            `;
            document.getElementById('inventory-tbody').appendChild(tr);
            window.closeModalById('modal-stok-obat');
            this.reset();
            showToast('Obat ' + name + ' ditambahkan ke inventory.', 'success');
        });
    </script>
</x-layouts.app>

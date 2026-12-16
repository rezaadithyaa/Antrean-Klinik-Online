<x-layouts.app title="Kelola Konten Edukasi" role="admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Kelola Konten Edukasi &amp; Pengumuman</h1>
                <p class="text-sm text-slate-700 mt-1">Tulis artikel kesehatan, panduan pasien, dan pengumuman klinik yang tampil di beranda.</p>
            </div>
            <x-button data-modal-open="modal-tambah-artikel">+ Tulis Artikel / Pengumuman</x-button>
        </div>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper border-b border-[#DDD8CE] text-xs font-bold text-slate-700">
                            <th class="py-3.5 px-5">Judul Konten</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Tanggal</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="articles-tbody" class="divide-y divide-[#EAE5DC]">
                        <tr>
                            <td class="py-4 px-5 font-semibold text-ink">Mengelola Tekanan Darah Tinggi Secara Rutin di Rumah</td>
                            <td class="py-4 px-5"><x-badge variant="info">Penyakit Kronis</x-badge></td>
                            <td class="py-4 px-5 text-slate-700">14 Des 2026</td>
                            <td class="py-4 px-5"><x-badge variant="success">Terbit</x-badge></td>
                            <td class="py-4 px-5 text-right">
                                <button type="button" onclick="this.closest('tr').remove(); showToast('Artikel dihapus.', 'info');" class="text-xs font-semibold text-rose-700 hover:underline min-h-[36px]">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <x-modal id="modal-tambah-artikel" title="Tulis Artikel Edukasi Baru" maxWidth="max-w-xl">
        <form id="add-article-form" class="space-y-4">
            <x-input label="Judul Artikel" name="art_title" placeholder="Judul artikel atau pengumuman" required />
            <x-input label="Kategori" name="art_cat" type="select">
                <option>Kesehatan Umum</option>
                <option>Ibu &amp; Anak</option>
                <option>Penyakit Kronis</option>
                <option>Pengumuman Klinik</option>
            </x-input>
            <x-input label="Isi Artikel" name="art_body" type="textarea" rows="4" placeholder="Tuliskan ringkasan atau isi artikel..." required />
            <div class="flex justify-end gap-2">
                <x-button type="button" variant="outline" data-modal-close>Batal</x-button>
                <x-button type="submit">Terbitkan</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        document.getElementById('add-article-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const title = document.getElementById('art_title').value.trim();
            const cat = document.getElementById('art_cat').value;
            if (!title) return;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-4 px-5 font-semibold text-ink">${title}</td>
                <td class="py-4 px-5"><span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-sky-50 text-sky-900 border-sky-300">${cat}</span></td>
                <td class="py-4 px-5 text-slate-700">16 Des 2026</td>
                <td class="py-4 px-5"><span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border bg-emerald-50 text-emerald-800 border-emerald-300">Terbit</span></td>
                <td class="py-4 px-5 text-right"><button type="button" onclick="this.closest('tr').remove(); showToast('Artikel dihapus.', 'info');" class="text-xs font-semibold text-rose-700 hover:underline min-h-[36px]">Hapus</button></td>
            `;
            document.getElementById('articles-tbody').appendChild(tr);
            window.closeModalById('modal-tambah-artikel');
            this.reset();
            showToast('Artikel berhasil diterbitkan.', 'success');
        });
    </script>
</x-layouts.app>

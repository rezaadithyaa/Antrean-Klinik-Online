<x-layouts.app title="Panduan & Edukasi Kesehatan" role="guest">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
        <div class="max-w-3xl space-y-3">
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink">Panduan &amp; Edukasi Kesehatan</h1>
            <p class="text-slate-700 text-base leading-relaxed">Artikel kesehatan dari dokter Klinik Rumah Sakti R4, alur penggunaan antrean online, serta jawaban atas pertanyaan pasien.</p>
        </div>

        {{-- Pencarian & Filter Kategori Nyata (R-26 + R-27 Empty State) --}}
        <section class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori artikel">
                    @foreach(['Semua', 'Kesehatan Umum', 'Ibu & Anak', 'Penyakit Kronis'] as $idx => $cat)
                        <button type="button" data-article-cat="{{ $cat }}"
                                class="px-4 min-h-[40px] rounded-md text-sm font-semibold border transition-colors {{ $idx === 0 ? 'bg-primary-700 text-white border-primary-700' : 'bg-white text-ink border-[#C8C1B4] hover:bg-stone-soft' }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <div class="w-full md:w-72">
                    <label for="article-search" class="sr-only">Cari artikel kesehatan</label>
                    <input id="article-search" type="search" placeholder="Cari topik artikel..."
                           class="w-full min-h-[44px] rounded-md border border-[#C8C1B4] bg-white px-3.5 py-2 text-sm text-ink placeholder:text-slate-500">
                </div>
            </div>

            <div id="article-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $articles = [
                        ['cat' => 'Penyakit Kronis', 'variant' => 'info', 'title' => 'Mengelola Tekanan Darah Tinggi Secara Rutin di Rumah', 'author' => 'Rakan Danendra Darmawan (NRP: 152025099)', 'date' => '14 Des 2026', 'excerpt' => 'Tips memantau tensi harian, membatasi garam, dan kepatuhan minum obat antihipertensi.'],
                        ['cat' => 'Ibu & Anak', 'variant' => 'success', 'title' => 'Kapan Anak Demam Perlu Segera Dibawa ke IGD?', 'author' => 'Rexa Nafis Pragata (NRP: 152025055)', 'date' => '12 Des 2026', 'excerpt' => 'Kenali tanda bahaya demam tinggi, kejang demam, dan dehidrasi pada anak balita.'],
                        ['cat' => 'Kesehatan Umum', 'variant' => 'primary', 'title' => 'Pentingnya Cek Kesehatan Berkala Setiap 6 Bulan', 'author' => 'Reza Adithya Wijaya (NRP: 152025054)', 'date' => '10 Des 2026', 'excerpt' => 'Deteksi dini kolesterol, gula darah, dan fungsi ginjal membantu mencegah komplikasi.'],
                    ];
                @endphp
                @foreach($articles as $art)
                    <article data-article-card data-category="{{ $art['cat'] }}" data-title="{{ strtolower($art['title'] . ' ' . $art['excerpt']) }}"
                             class="bg-white rounded-lg border border-[#DDD8CE] p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <x-badge :variant="$art['variant']">{{ $art['cat'] }}</x-badge>
                                <span class="text-xs text-slate-600">{{ $art['date'] }}</span>
                            </div>
                            <h2 class="font-display font-bold text-lg text-ink leading-snug">{{ $art['title'] }}</h2>
                            <p class="text-sm text-slate-700 mt-2 leading-relaxed">{{ $art['excerpt'] }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-[#EAE5DC] flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-600">{{ $art['author'] }}</span>
                            <button type="button" data-modal-open="modal-artikel" class="text-sm font-semibold text-primary-800 hover:underline min-h-[44px] inline-flex items-center">
                                Baca Artikel
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Empty State (R-27) --}}
            <div id="article-empty-state" class="hidden bg-white rounded-lg border border-[#DDD8CE] p-8 text-center space-y-3">
                <p class="font-display font-bold text-lg text-ink">Artikel tidak ditemukan</p>
                <p class="text-sm text-slate-600">Tidak ada artikel yang sesuai dengan kata kunci atau kategori yang dipilih.</p>
                <x-button type="button" variant="outline" onclick="resetArticleFilter()">Tampilkan Semua Artikel</x-button>
            </div>
        </section>

        {{-- Panduan Memakai Website (4 langkah sesuai alur produk, bukan template 3 langkah) --}}
        <section id="panduan" class="space-y-5 pt-4 border-t border-[#DDD8CE]">
            <h2 class="font-display text-2xl font-bold text-ink">Alur Pendaftaran Antrean Online</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @php
                    $steps = [
                        ['no' => 'Langkah 1', 'title' => 'Masuk atau Daftar Akun', 'desc' => 'Buat akun pasien memakai email atau nomor HP aktif untuk mulai mendaftar.'],
                        ['no' => 'Langkah 2', 'title' => 'Isi Poli & Keluhan', 'desc' => 'Pilih jadwal dokter lalu tuliskan keluhan utama, riwayat penyakit, dan alergi.'],
                        ['no' => 'Langkah 3', 'title' => 'Verifikasi oleh Dokter', 'desc' => 'Dokter meninjau keluhan Anda untuk menerbitkan nomor antrean atau mengarahkan ke IGD.'],
                        ['no' => 'Langkah 4', 'title' => 'Pantau Ruang Tunggu', 'desc' => 'Pantau giliran dari dashboard pasien atau layar TV ruang tunggu klinik.'],
                    ];
                @endphp
                @foreach($steps as $s)
                    <x-card>
                        <div class="text-xs font-bold text-primary-700 mb-1.5">{{ $s['no'] }}</div>
                        <h3 class="font-display font-bold text-base text-ink">{{ $s['title'] }}</h3>
                        <p class="text-sm text-slate-700 mt-1.5 leading-relaxed">{{ $s['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </section>

        {{-- FAQ Spesifik Produk (R-28) --}}
        <section class="space-y-4 max-w-3xl">
            <h2 class="font-display text-2xl font-bold text-ink">Pertanyaan Umum Pasien</h2>
            <div class="space-y-3">
                @php
                    $faqs = [
                        ['q' => 'Mengapa nomor antrean tidak langsung keluar setelah mengirim formulir?', 'a' => 'Dokter memverifikasi keluhan Anda terlebih dahulu untuk memastikan tingkat kegawatan dan kesesuaian poli.'],
                        ['q' => 'Apa yang terjadi jika saya terlambat saat nomor dipanggil?', 'a' => 'Admin loket akan menandai nomor sebagai terlewati sementara. Silakan melapor ke meja pendaftaran saat tiba di klinik.'],
                        ['q' => 'Bagaimana cara mencetak ringkasan rekam medis kunjungan saya?', 'a' => 'Masuk ke portal pasien, buka menu Riwayat Medis, lalu klik tombol Cetak Ringkasan Kunjungan.'],
                    ];
                @endphp
                @foreach($faqs as $faq)
                    <details class="group bg-white rounded-lg border border-[#DDD8CE] p-5">
                        <summary class="flex items-center justify-between font-semibold text-ink list-none min-h-[32px]">
                            <span>{{ $faq['q'] }}</span>
                            <span class="text-primary-700 font-bold ml-4">+</span>
                        </summary>
                        <p class="text-sm text-slate-700 mt-3 leading-relaxed">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>

    <x-modal id="modal-artikel" title="Mengelola Tekanan Darah Tinggi Secara Rutin di Rumah" maxWidth="max-w-2xl">
        <div class="space-y-4 text-sm text-slate-800 leading-relaxed">
            <div class="flex items-center gap-2 text-xs text-slate-600">
                <x-badge variant="info">Penyakit Kronis</x-badge>
                <span>Rakan Danendra Darmawan (NRP: 152025099) | 14 Des 2026</span>
            </div>
            <p>Hipertensi kerap tidak menimbulkan gejala yang jelas. Pengukuran tekanan darah secara berkala di rumah membantu dokter mengevaluasi efektivitas terapi obat Anda.</p>
            <ul class="list-disc pl-5 space-y-1.5">
                <li>Ukur tekanan darah pada waktu yang sama setiap pagi dan malam dalam kondisi duduk tenang.</li>
                <li>Batasi konsumsi garam harian maksimal 1 sendok teh (sekitar 5 gram).</li>
                <li>Jangan menghentikan obat antihipertensi tanpa berkonsultasi dengan dokter.</li>
            </ul>
        </div>
    </x-modal>

    <script>
        let currentCat = 'Semua';
        const searchInput = document.getElementById('article-search');
        const cards = document.querySelectorAll('[data-article-card]');
        const emptyState = document.getElementById('article-empty-state');

        function applyArticleFilter() {
            const q = (searchInput.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const catMatch = currentCat === 'Semua' || card.getAttribute('data-category') === currentCat;
                const textMatch = !q || card.getAttribute('data-title').includes(q);
                const show = catMatch && textMatch;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            emptyState.classList.toggle('hidden', visible > 0);
        }

        window.resetArticleFilter = function () {
            currentCat = 'Semua';
            searchInput.value = '';
            document.querySelectorAll('[data-article-cat]').forEach((b, idx) => {
                b.classList.toggle('bg-primary-700', idx === 0);
                b.classList.toggle('text-white', idx === 0);
                b.classList.toggle('border-primary-700', idx === 0);
                b.classList.toggle('bg-white', idx !== 0);
                b.classList.toggle('text-ink', idx !== 0);
            });
            applyArticleFilter();
        };

        document.querySelectorAll('[data-article-cat]').forEach((btn) => {
            btn.addEventListener('click', () => {
                currentCat = btn.getAttribute('data-article-cat');
                document.querySelectorAll('[data-article-cat]').forEach((b) => {
                    b.classList.remove('bg-primary-700', 'text-white', 'border-primary-700');
                    b.classList.add('bg-white', 'text-ink', 'border-[#C8C1B4]');
                });
                btn.classList.add('bg-primary-700', 'text-white', 'border-primary-700');
                btn.classList.remove('bg-white', 'text-ink', 'border-[#C8C1B4]');
                applyArticleFilter();
            });
        });

        searchInput.addEventListener('input', applyArticleFilter);
    </script>
</x-layouts.app>

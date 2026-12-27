<x-layouts.app title="Beranda" role="guest">
    {{-- 1. Crisp White-to-Mint Mist Hero --}}
    <section class="bg-gradient-to-b from-primary-50/70 via-white to-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28 text-center">
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-ink leading-[1.08] tracking-tight max-w-3xl mx-auto">
                Periksa lebih tenang,<br>
                antrean lebih terukur.
            </h1>

            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Keluhan Anda diverifikasi dokter sebelum nomor antrean diterbitkan, lengkap dengan pantauan ruang tunggu, rekam medis, dan farmasi terintegrasi.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="{{ url('/pasien/daftar-antrean') }}"
                   class="px-7 min-h-[48px] inline-flex items-center justify-center rounded-full bg-primary-700 text-white font-semibold text-sm sm:text-base hover:bg-primary-800 shadow-sm transition-colors">
                    Ambil Antrean Online
                </a>
                <a href="#layanan"
                   class="px-7 min-h-[48px] inline-flex items-center justify-center rounded-full bg-white border border-primary-700 text-primary-800 font-semibold text-sm sm:text-base hover:bg-primary-50 transition-colors">
                    Lihat Layanan Poli
                </a>
            </div>
        </div>
    </section>

    {{-- 2. Live Queue Strip --}}
    <section class="bg-white border-b border-[#E6E1D6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="shrink-0">
                    <div class="text-xs font-semibold text-primary-700">Pantauan Langsung</div>
                    <h2 class="font-display text-lg font-bold text-ink">Antrean Berjalan Hari Ini</h2>
                </div>

                <div class="queue-marquee flex-1" aria-label="Informasi antrean hari ini">
                    <div class="queue-marquee__track">
                        <div class="queue-marquee__group" aria-hidden="false">
                    @php
                        $liveQueues = [
                            ['poli' => 'Poli Umum', 'nomor' => 'A-014', 'sisa' => '6 kuota'],
                            ['poli' => 'Poli Gigi', 'nomor' => 'B-006', 'sisa' => '4 kuota'],
                            ['poli' => 'Poli Anak', 'nomor' => 'C-009', 'sisa' => '8 kuota'],
                            ['poli' => 'Penyakit Dalam', 'nomor' => 'D-004', 'sisa' => '3 kuota'],
                        ];
                    @endphp
                    @foreach($liveQueues as $q)
                        <div class="queue-marquee__card px-4 py-3 rounded-lg bg-paper border border-[#E2DDD3] flex items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-semibold text-ink">{{ $q['poli'] }}</div>
                                <div class="text-[11px] text-emerald-800 font-medium">Sisa {{ $q['sisa'] }}</div>
                            </div>
                            <div class="font-display font-extrabold text-lg text-primary-800 tabular-nums">{{ $q['nomor'] }}</div>
                        </div>
                    @endforeach
                        </div>
                        <div class="queue-marquee__group" aria-hidden="true" inert>
                            @foreach($liveQueues as $q)
                                <div class="queue-marquee__card px-4 py-3 rounded-lg bg-paper border border-[#E2DDD3] flex items-center justify-between gap-2">
                                    <div>
                                        <div class="text-xs font-semibold text-ink">{{ $q['poli'] }}</div>
                                        <div class="text-[11px] text-emerald-800 font-medium">Sisa {{ $q['sisa'] }}</div>
                                    </div>
                                    <div class="font-display font-extrabold text-lg text-primary-800 tabular-nums">{{ $q['nomor'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ url('/ruang-tunggu') }}" class="text-sm font-semibold text-primary-800 hover:underline shrink-0">
                    Buka Layar TV
                </a>
            </div>
        </div>
    </section>

    {{-- 2.5. Profil Rumah Sakit (Abu lembut) --}}
    <section id="profil-klinik" class="scroll-mt-16 py-16 sm:py-20 bg-stone-soft border-b border-[#E6E1D6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Kiri: Gambar Rumah Sakit --}}
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-[#DDD6CA] bg-white shadow-sm">
                    <img src="{{ asset('images/rumah-sakti-r4.jpg') }}"
                         alt="Gedung Klinik Rumah Sakti R4"
                         class="w-full aspect-[4/3] object-cover" />
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="p-4 rounded-xl bg-primary-900 text-white text-center">
                        <div class="font-display text-2xl sm:text-3xl font-extrabold tabular-nums">{{ $stats['polyclinics'] ?? $polyclinics->count() }}</div>
                        <div class="text-[11px] font-medium text-primary-100 mt-0.5">Poliklinik Aktif</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#DDD6CA] text-center">
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-primary-800 tabular-nums">{{ $stats['doctors'] ?? 0 }}</div>
                        <div class="text-[11px] font-medium text-slate-600 mt-0.5">Dokter Bertugas</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#DDD6CA] text-center">
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-primary-800 tabular-nums">{{ $stats['today_queues'] ?? 0 }}</div>
                        <div class="text-[11px] font-medium text-slate-600 mt-0.5">Antrean Hari Ini</div>
                    </div>
                </div>
            </div>

            {{-- Kanan: Penjelasan Profil Rumah Sakit --}}
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-primary-200 text-xs font-semibold text-primary-800">
                    Profil Rumah Sakit
                </div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-ink leading-tight">
                    Mengenal Klinik Rumah Sakti R4
                </h2>
                <p class="text-base text-slate-700 leading-relaxed">
                    Klinik Rumah Sakti R4 hadir untuk memberikan pelayanan kesehatan rawat jalan yang cepat, tertib, dan berfokus pada keselamatan pasien. Melalui sistem antrean online terintegrasi, setiap keluhan awal pasien ditinjau terlebih dahulu oleh dokter sebelum nomor antrean diterbitkan agar kasus darurat dapat segera diarahkan ke IGD.
                </p>

                <ul class="space-y-2.5 text-sm text-slate-700">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 w-1.5 h-1.5 rounded-full bg-primary-700 shrink-0"></span>
                        <span>Verifikasi keluhan awal langsung oleh dokter jaga sebelum nomor antrean diterbitkan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 w-1.5 h-1.5 rounded-full bg-primary-700 shrink-0"></span>
                        <span>Rekam medis dan resep farmasi terhubung dalam satu sistem layanan klinik.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 w-1.5 h-1.5 rounded-full bg-primary-700 shrink-0"></span>
                        <span>Pemantauan status panggilan secara langsung melalui layar ruang tunggu.</span>
                    </li>
                </ul>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-white border border-[#DDD6CA] space-y-1">
                        <div class="text-xs font-semibold text-primary-700">Jam Operasional</div>
                        <div class="text-sm font-bold text-ink">Senin – Sabtu, 08.00 – 18.00 WIB</div>
                        <div class="text-xs text-slate-600">Sesuai jadwal dokter aktif</div>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-[#DDD6CA] space-y-1">
                        <div class="text-xs font-semibold text-primary-700">Layanan &amp; Kontak</div>
                        <div class="text-sm font-bold text-ink">(021) 555-0199</div>
                        <div class="text-xs text-slate-600">Loket pendaftaran &amp; informasi</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Interactive Split Poli Explorer (Putih) --}}
    <section id="layanan" class="scroll-mt-16 py-16 sm:py-20 bg-white border-b border-[#E6E1D6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-ink">Poli &amp; Layanan Klinik</h2>
                <p class="text-slate-700 mt-2 text-base">Pilih poli untuk melihat dokter yang bertugas, cakupan pemeriksaan, dan sisa kuota hari ini.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 divide-y divide-[#DDD6CA] border-t border-b border-[#DDD6CA]" role="tablist" aria-label="Daftar Poli Klinik">
                    @php
                        $polis = [
                            ['id' => 'umum', 'no' => '01', 'name' => 'Poli Umum', 'dokter' => 'dr. Bagus Santoso', 'jam' => '08.00 - 14.00 WIB', 'kuota' => '6 dari 24 kuota tersedia', 'desc' => 'Melayani konsultasi keluhan umum, pemeriksaan fisik, cek tekanan darah, surat keterangan sehat, serta rujukan spesialis bila diperlukan.'],
                            ['id' => 'gigi', 'no' => '02', 'name' => 'Poli Gigi & Mulut', 'dokter' => 'drg. Sari Wulandari', 'jam' => '09.00 - 15.00 WIB', 'kuota' => '4 dari 14 kuota tersedia', 'desc' => 'Melayani pembersihan karang gigi (scaling), penambalan gigi berlubang, pencabutan, dan konsultasi kesehatan gusi.'],
                            ['id' => 'anak', 'no' => '03', 'name' => 'Poli Anak', 'dokter' => 'dr. Maya Putri, Sp.A', 'jam' => '08.30 - 13.30 WIB', 'kuota' => '8 dari 16 kuota tersedia', 'desc' => 'Pemeriksaan kesehatan bayi dan anak, pemantauan tumbuh kembang, imunisasi dasar lengkap, serta konsultasi gizi anak.'],
                            ['id' => 'dalam', 'no' => '04', 'name' => 'Poli Penyakit Dalam', 'dokter' => 'dr. Nadira Kusuma, Sp.PD', 'jam' => '13.00 - 18.00 WIB', 'kuota' => '3 dari 12 kuota tersedia', 'desc' => 'Penanganan hipertensi, diabetes melitus, gangguan pencernaan kronis, kolesterol, dan kontrol pengobatan jangka panjang.'],
                        ];
                    @endphp
                    @foreach($polis as $idx => $p)
                        <button type="button" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                data-poli-select="{{ $p['id'] }}"
                                data-poli-title="{{ $p['name'] }}"
                                data-poli-dokter="{{ $p['dokter'] }}"
                                data-poli-jam="{{ $p['jam'] }}"
                                data-poli-kuota="{{ $p['kuota'] }}"
                                data-poli-desc="{{ $p['desc'] }}"
                                class="w-full text-left py-5 px-4 flex items-center justify-between gap-4 transition-colors {{ $idx === 0 ? 'bg-white border-l-4 border-primary-700' : 'hover:bg-stone-soft/70' }}">
                            <span class="flex items-baseline gap-4">
                                <span class="font-display font-bold text-sm text-primary-700 tabular-nums">{{ $p['no'] }}</span>
                                <span class="font-display font-bold text-xl text-ink">{{ $p['name'] }}</span>
                            </span>
                            <span class="text-xs font-semibold text-slate-600 shrink-0">{{ $p['jam'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-7 bg-white rounded-xl border border-[#DDD6CA] p-7 sm:p-9 space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-[#EAE5DC]">
                        <div>
                            <div class="text-xs font-semibold text-primary-700">Detail Layanan Poli</div>
                            <h3 id="poli-detail-title" class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Poli Umum</h3>
                        </div>
                        <span id="poli-detail-kuota" class="px-3 py-1.5 rounded-md bg-emerald-50 border border-emerald-300 text-xs font-semibold text-emerald-900">
                            6 dari 24 kuota tersedia
                        </span>
                    </div>

                    <p id="poli-detail-desc" class="text-base text-slate-700 leading-relaxed">
                        Melayani konsultasi keluhan umum, pemeriksaan fisik, cek tekanan darah, surat keterangan sehat, serta rujukan spesialis bila diperlukan.
                    </p>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-lg bg-paper border border-[#E2DDD3] text-sm">
                        <div>
                            <dt class="text-xs text-slate-600">Dokter Bertugas</dt>
                            <dd id="poli-detail-dokter" class="font-semibold text-ink mt-0.5">dr. Bagus Santoso</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-600">Jam Praktik Hari Ini</dt>
                            <dd id="poli-detail-jam" class="font-semibold text-ink tabular-nums mt-0.5">08.00 - 14.00 WIB</dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <x-button href="{{ url('/pasien/daftar-antrean') }}" size="lg">Daftar ke Poli Ini</x-button>
                        <x-button href="#jadwal-dokter" variant="outline" size="lg">Lihat Jadwal Lengkap</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Profil Dokter (Carousel ala Hermina) & Jadwal Praktik (Abu lembut) --}}
    <section id="jadwal-dokter" class="scroll-mt-16 py-16 bg-stone-soft border-b border-[#E6E1D6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            {{-- 4a. Dokter-Dokter Klinik Rumah Sakti R4 (Kiri: Judul & Search, Kanan: Carousel 3 Kartu) --}}
            @php
                // 4 Anggota Kelompok masuk sebagai Dokter & tampil paling awal (urutan 1-4)
                // Ubah name, nrp, specialty, dan photo (mis. asset('images/reza.png')) sesuai data asli
                $doctorProfiles = [
                    [
                        'name' => 'Reza Adithya Wijaya',
                        'nrp' => '152025054',
                        'specialty' => 'Poli Umum',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'RA',
                        'photo' => asset('images/reza.png'),
                    ],
                    [
                        'name' => 'Nurizki',
                        'nrp' => '152025035',
                        'specialty' => 'Poli Gigi & Mulut',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'NU',
                        'photo' => asset('images/nurizki.png'),
                    ],
                    [
                        'name' => 'Rexa Nafis Pragata',
                        'nrp' => '152025055',
                        'specialty' => 'Poli Anak',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'RN',
                        'photo' => asset('images/rexa.png'),
                        'photo_class' => 'scale-[1.18] origin-bottom',
                    ],
                    [
                        'name' => 'Rakan Danendra Darmawan',
                        'nrp' => '152025099',
                        'specialty' => 'Penyakit Dalam',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'RD',
                        'photo' => asset('images/rakan.png'),
                        'photo_class' => 'scale-[1] origin-bottom',
                    ],

                    // 4 Dokter dari Data Dummy Jadwal
                    [
                        'name' => 'dr. Bagus Santoso',
                        'specialty' => 'Poli Umum',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'BS',
                        'photo' => asset('images/bagus.png'),
                    ],
                    [
                        'name' => 'drg. Sari Wulandari',
                        'specialty' => 'Poli Gigi',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'SW',
                        'photo' => asset('images/sari.png'),
                        'photo_class' => 'scale-[1.00] origin-bottom',
                    ],
                    [
                        'name' => 'dr. Maya Putri, Sp.A',
                        'specialty' => 'Poli Anak',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'MP',
                        'photo' => asset('images/maya.png'),
                        'photo_class' => 'scale-[1.00] origin-bottom',
                    ],
                    [
                        'name' => 'dr. Nadira Kusuma, Sp.PD',
                        'specialty' => 'Penyakit Dalam',
                        'clinic' => 'Klinik Rumah Sakti R4',
                        'initials' => 'NK',
                        'photo' => asset('images/nadira.png'),
                        'photo_class' => 'scale-[1.00] origin-bottom',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                {{-- Kiri: Judul, Deskripsi, Link & Search --}}
                <div class="lg:col-span-4 space-y-5">
                    <div class="space-y-3">
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-ink leading-tight">
                            Dokter-Dokter Klinik Rumah Sakti R4
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Mengupayakan kenyamanan dan kesembuhan Anda adalah prioritas pelayanan kami.
                        </p>
                    </div>

                    <div>
                        <a href="#tabel-jadwal-dokter"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-ink hover:text-primary-700 transition-colors">
                            <span>Lihat Semua Dokter</span>
                            <svg class="w-4 h-4 text-primary-700" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>

                    <form id="doctor-search-form" class="flex items-stretch rounded-lg bg-white border border-[#C8C1B4] overflow-hidden shadow-xs">
                        <div class="flex items-center pl-3.5 text-slate-500">
                            <svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </div>
                        <input id="doctor-search-input"
                               type="text"
                               placeholder="Nama Dokter atau Poli..."
                               aria-label="Cari nama dokter atau poli"
                               class="flex-1 min-w-0 px-3 py-2.5 text-sm text-ink placeholder:text-slate-400 bg-transparent focus:outline-none" />
                        <button type="submit"
                                class="px-5 bg-primary-700 hover:bg-primary-800 text-white text-sm font-semibold transition-colors shrink-0">
                            Cari
                        </button>
                    </form>
                </div>

                {{-- Kanan: Marquee Kartu Dokter bergerak terus ke kiri --}}
                <div class="lg:col-span-8 relative">
                    <div id="doctor-marquee-viewport" class="doctor-marquee py-2 -my-2" aria-label="Daftar dokter klinik">
                        <div id="doctor-marquee-track" class="doctor-marquee__track">
                            {{-- Group 1 (utama) --}}
                            <div class="doctor-marquee__group" aria-hidden="false">
                                @foreach($doctorProfiles as $doc)
                                    <article data-doctor-card
                                             data-search="{{ strtolower($doc['name'] . ' ' . $doc['specialty'] . ' ' . ($doc['nrp'] ?? '')) }}"
                                             class="group shrink-0 w-[235px] sm:w-[250px] bg-white rounded-xl border border-[#DDD6CA] overflow-hidden flex flex-col transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-md hover:border-primary-300">
                                        {{-- Area Foto Portrait --}}
                                        <div class="relative aspect-[4/4.5] bg-gradient-to-b from-slate-200 via-slate-100 to-slate-200 overflow-hidden flex items-end justify-center">
                                            @if(!empty($doc['photo']))
                                                <div class="w-full h-full flex items-end justify-center transition-transform duration-500 ease-out group-hover:scale-105 origin-bottom">
                                                    <img src="{{ $doc['photo'] }}"
                                                         alt="{{ $doc['name'] }}"
                                                         class="w-full h-full object-contain object-bottom {{ $doc['photo_class'] ?? 'scale-[1.08] origin-bottom' }}" />
                                                </div>
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-slate-500">
                                                    <div class="w-20 h-20 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center font-display font-bold text-2xl text-primary-800">
                                                        {{ $doc['initials'] }}
                                                    </div>
                                                    <span class="text-[11px] font-medium text-slate-500">Foto Dokter</span>
                                                </div>
                                            @endif

                                            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-slate-900/35 to-transparent pointer-events-none"></div>

                                            <span class="absolute left-3 bottom-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-xs font-semibold text-primary-800 shadow-xs">
                                                <svg class="w-3.5 h-3.5 text-primary-700 shrink-0" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                                <span>{{ $doc['specialty'] }}</span>
                                            </span>
                                        </div>

                                        {{-- Nama, NRP & Lokasi Klinik --}}
                                        <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                            <div class="space-y-0.5">
                                                <h3 class="font-display font-bold text-base text-ink leading-snug line-clamp-2">
                                                    {{ $doc['name'] }}
                                                </h3>
                                                @if(!empty($doc['nrp']))
                                                    <p class="text-xs font-medium text-slate-600 tabular-nums">{{ $doc['nrp'] }}</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                                <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4" />
                                                </svg>
                                                <span class="truncate">{{ $doc['clinic'] }}</span>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            {{-- Group 2 (duplikat untuk loop mulus ke kiri) --}}
                            <div class="doctor-marquee__group doctor-marquee__group--clone" aria-hidden="true" inert>
                                @foreach($doctorProfiles as $doc)
                                    <article class="group shrink-0 w-[235px] sm:w-[250px] bg-white rounded-xl border border-[#DDD6CA] overflow-hidden flex flex-col transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-md hover:border-primary-300">
                                        <div class="relative aspect-[4/4.5] bg-gradient-to-b from-slate-200 via-slate-100 to-slate-200 overflow-hidden flex items-end justify-center">
                                            @if(!empty($doc['photo']))
                                                <div class="w-full h-full flex items-end justify-center transition-transform duration-500 ease-out group-hover:scale-105 origin-bottom">
                                                    <img src="{{ $doc['photo'] }}"
                                                         alt="{{ $doc['name'] }}"
                                                         class="w-full h-full object-contain object-bottom {{ $doc['photo_class'] ?? 'scale-[1.08] origin-bottom' }}" />
                                                </div>
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-slate-500">
                                                    <div class="w-20 h-20 rounded-full bg-white/90 border border-slate-200 shadow-xs flex items-center justify-center font-display font-bold text-2xl text-primary-800">
                                                        {{ $doc['initials'] }}
                                                    </div>
                                                    <span class="text-[11px] font-medium text-slate-500">Foto Dokter</span>
                                                </div>
                                            @endif

                                            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-slate-900/35 to-transparent pointer-events-none"></div>

                                            <span class="absolute left-3 bottom-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-xs font-semibold text-primary-800 shadow-xs">
                                                <svg class="w-3.5 h-3.5 text-primary-700 shrink-0" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                                <span>{{ $doc['specialty'] }}</span>
                                            </span>
                                        </div>

                                        <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                            <div class="space-y-0.5">
                                                <h3 class="font-display font-bold text-base text-ink leading-snug line-clamp-2">
                                                    {{ $doc['name'] }}
                                                </h3>
                                                @if(!empty($doc['nrp']))
                                                    <p class="text-xs font-medium text-slate-600 tabular-nums">{{ $doc['nrp'] }}</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                                <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4" />
                                                </svg>
                                                <span class="truncate">{{ $doc['clinic'] }}</span>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Pesan jika pencarian kosong --}}
                    <div id="doctor-empty-state" class="hidden py-12 text-center bg-white rounded-xl border border-[#DDD6CA] text-sm text-slate-600">
                        Dokter tidak ditemukan. Coba kata kunci lain atau kosongkan pencarian.
                    </div>
                </div>
            </div>

            {{-- 4b. Tabel Jadwal Praktik Dokter --}}
            <div id="tabel-jadwal-dokter" class="scroll-mt-20 pt-10 border-t border-[#DDD6CA] space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink">Jadwal Praktik Dokter</h2>
                    <p class="text-sm text-slate-700 mt-1">Saring jadwal praktik berdasarkan poli tujuan Anda.</p>
                </div>

                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter jadwal berdasarkan poli">
                    @foreach(['Semua', 'Poli Umum', 'Poli Gigi', 'Poli Anak', 'Penyakit Dalam'] as $idx => $poliFilter)
                        <button type="button" data-schedule-filter="{{ $poliFilter }}"
                                class="px-3.5 min-h-[40px] rounded-md text-xs font-semibold border transition-colors {{ $idx === 0 ? 'bg-primary-700 text-white border-primary-700' : 'bg-paper text-ink border-[#C8C1B4] hover:bg-stone-soft' }}">
                            {{ $poliFilter }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto border-t border-b border-[#DDD6CA]">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#DDD6CA] text-xs font-bold text-slate-600">
                            <th class="py-3.5 pr-4">Nama Dokter</th>
                            <th class="py-3.5 px-4">Poli</th>
                            <th class="py-3.5 px-4">Hari Praktik</th>
                            <th class="py-3.5 px-4">Jam</th>
                            <th class="py-3.5 px-4">Sisa Kuota</th>
                            <th class="py-3.5 pl-4 text-right">Pendaftaran</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-table-body" class="divide-y divide-[#EAE5DC]">
                        @php
                            $schedules = [
                                ['dokter' => 'dr. Bagus Santoso', 'poli' => 'Poli Umum', 'hari' => 'Senin - Jumat', 'jam' => '08.00 - 14.00 WIB', 'kuota' => '6 dari 24', 'var' => 'success'],
                                ['dokter' => 'drg. Sari Wulandari', 'poli' => 'Poli Gigi', 'hari' => 'Senin, Rabu, Jumat', 'jam' => '09.00 - 15.00 WIB', 'kuota' => '4 dari 14', 'var' => 'warning'],
                                ['dokter' => 'dr. Maya Putri, Sp.A', 'poli' => 'Poli Anak', 'hari' => 'Selasa, Kamis, Sabtu', 'jam' => '08.30 - 13.30 WIB', 'kuota' => '8 dari 16', 'var' => 'success'],
                                ['dokter' => 'dr. Nadira Kusuma, Sp.PD', 'poli' => 'Penyakit Dalam', 'hari' => 'Senin - Kamis', 'jam' => '13.00 - 18.00 WIB', 'kuota' => '3 dari 12', 'var' => 'warning'],
                            ];
                        @endphp
                        @foreach($schedules as $row)
                            <tr data-poli="{{ $row['poli'] }}" class="hover:bg-paper transition-colors">
                                <td class="py-4 pr-4 font-semibold text-ink">{{ $row['dokter'] }}</td>
                                <td class="py-4 px-4 text-slate-700">{{ $row['poli'] }}</td>
                                <td class="py-4 px-4 text-slate-700">{{ $row['hari'] }}</td>
                                <td class="py-4 px-4 text-slate-700 tabular-nums">{{ $row['jam'] }}</td>
                                <td class="py-4 px-4"><x-badge :variant="$row['var']">{{ $row['kuota'] }}</x-badge></td>
                                <td class="py-4 pl-4 text-right">
                                    <a href="{{ url('/pasien/daftar-antrean') }}" class="font-semibold text-primary-800 hover:underline">Pilih Jadwal</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </section>

    {{-- 5. Edukasi & Informasi Klinik (Putih) --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink">Panduan &amp; Edukasi Pasien</h2>
                <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                    Artikel kesehatan ditulis oleh tim dokter Klinik Rumah Sakti R4 untuk membantu pasien memahami penanganan awal sebelum berkunjung.
                </p>
                <div class="pt-2">
                    <x-button href="{{ url('/edukasi') }}" variant="outline">Buka Pusat Edukasi &amp; FAQ</x-button>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <article class="bg-white rounded-xl border border-[#DDD6CA] p-6 flex flex-col justify-between">
                    <div>
                        <x-badge variant="info" class="mb-3">Penyakit Kronis</x-badge>
                        <h3 class="font-display font-bold text-lg text-ink leading-snug">Mengelola Tekanan Darah Tinggi Secara Rutin di Rumah</h3>
                        <p class="text-sm text-slate-700 mt-2 leading-relaxed">Panduan mengukur tensi harian dan jadwal kontrol berkala.</p>
                    </div>
                    <a href="{{ url('/edukasi') }}" class="mt-4 text-sm font-semibold text-primary-800 hover:underline">Baca artikel</a>
                </article>

                <article class="bg-white rounded-xl border border-[#DDD6CA] p-6 flex flex-col justify-between">
                    <div>
                        <x-badge variant="success" class="mb-3">Ibu &amp; Anak</x-badge>
                        <h3 class="font-display font-bold text-lg text-ink leading-snug">Kapan Anak Demam Perlu Segera Dibawa ke IGD?</h3>
                        <p class="text-sm text-slate-700 mt-2 leading-relaxed">Kenali tanda bahaya demam tinggi pada balita sebelum mendaftar reguler.</p>
                    </div>
                    <a href="{{ url('/edukasi') }}" class="mt-4 text-sm font-semibold text-primary-800 hover:underline">Baca artikel</a>
                </article>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-poli-select]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-poli-select]').forEach((b) => {
                    b.classList.remove('bg-white', 'border-l-4', 'border-primary-700');
                    b.classList.add('hover:bg-stone-soft/70');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('bg-white', 'border-l-4', 'border-primary-700');
                btn.classList.remove('hover:bg-stone-soft/70');
                btn.setAttribute('aria-selected', 'true');

                document.getElementById('poli-detail-title').textContent = btn.getAttribute('data-poli-title');
                document.getElementById('poli-detail-dokter').textContent = btn.getAttribute('data-poli-dokter');
                document.getElementById('poli-detail-jam').textContent = btn.getAttribute('data-poli-jam');
                document.getElementById('poli-detail-kuota').textContent = btn.getAttribute('data-poli-kuota');
                document.getElementById('poli-detail-desc').textContent = btn.getAttribute('data-poli-desc');
            });
        });

        document.querySelectorAll('[data-schedule-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-schedule-filter');
                document.querySelectorAll('[data-schedule-filter]').forEach((b) => {
                    b.classList.remove('bg-primary-700', 'text-white', 'border-primary-700');
                    b.classList.add('bg-paper', 'text-ink', 'border-[#C8C1B4]');
                });
                btn.classList.add('bg-primary-700', 'text-white', 'border-primary-700');
                btn.classList.remove('bg-paper', 'text-ink', 'border-[#C8C1B4]');

                document.querySelectorAll('#schedule-table-body tr').forEach((row) => {
                    const poli = row.getAttribute('data-poli');
                    row.classList.toggle('hidden', selected !== 'Semua' && poli !== selected);
                });
            });
        });

        // Pencarian Dokter pada Marquee
        (() => {
            const viewport = document.getElementById('doctor-marquee-viewport');
            const searchForm = document.getElementById('doctor-search-form');
            const searchInput = document.getElementById('doctor-search-input');
            const emptyState = document.getElementById('doctor-empty-state');
            const cards = Array.from(document.querySelectorAll('[data-doctor-card]'));

            if (!viewport || cards.length === 0) return;

            const applySearch = () => {
                const q = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const haystack = card.getAttribute('data-search') || '';
                    const match = q === '' || haystack.includes(q);
                    card.classList.toggle('hidden', !match);
                    if (match) visibleCount += 1;
                });

                viewport.classList.toggle('is-searching', q !== '');
                const hasVisible = visibleCount > 0;
                emptyState?.classList.toggle('hidden', hasVisible);
                viewport.classList.toggle('hidden', !hasVisible);
            };

            searchForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                applySearch();
            });

            searchInput?.addEventListener('input', applySearch);
        })();
    </script>
</x-layouts.app>

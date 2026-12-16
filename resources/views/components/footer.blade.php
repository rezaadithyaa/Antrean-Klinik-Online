<footer class="bg-primary-900 text-primary-100 border-t border-primary-800 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-6 space-y-4">
                <div class="font-display font-bold text-xl text-white">Klinik Rumah Sakti R4</div>
                <p class="text-sm text-primary-100/90 leading-relaxed max-w-md">
                    Jl. Kesehatan Raya No. 4, Jakarta Selatan. Buka Senin sampai Sabtu (07.00 - 21.00 WIB) dan Minggu (08.00 - 15.00 WIB).
                </p>
                <div class="pt-1">
                    <a href="tel:0215550199" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-white hover:bg-primary-50 text-primary-900 text-sm font-semibold transition-colors">
                        Layanan Darurat &amp; IGD: (021) 555-0199
                    </a>
                </div>
            </div>

            <div class="lg:col-span-3 space-y-3">
                <h3 class="font-display font-semibold text-white text-sm">Layanan Pasien</h3>
                <ul class="space-y-2 text-sm text-primary-100/90">
                    <li><a href="{{ url('/pasien/daftar-antrean') }}" class="hover:text-white underline-offset-4 hover:underline">Ambil Antrean Online</a></li>
                    <li><a href="{{ url('/#jadwal-dokter') }}" class="hover:text-white underline-offset-4 hover:underline">Jadwal Praktik Dokter</a></li>
                    <li><a href="{{ url('/ruang-tunggu') }}" class="hover:text-white underline-offset-4 hover:underline">Layar Ruang Tunggu</a></li>
                    <li><a href="{{ url('/edukasi') }}" class="hover:text-white underline-offset-4 hover:underline">Panduan &amp; Edukasi</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 space-y-3">
                <h3 class="font-display font-semibold text-white text-sm">Akses Portal</h3>
                <ul class="space-y-2 text-sm text-primary-100/90">
                    <li><a href="{{ url('/login') }}" class="hover:text-white underline-offset-4 hover:underline">Masuk Akun</a></li>
                    <li><a href="{{ url('/register') }}" class="hover:text-white underline-offset-4 hover:underline">Registrasi Pasien Baru</a></li>
                    <li><a href="{{ url('/dokter/dashboard') }}" class="hover:text-white underline-offset-4 hover:underline">Portal Dokter</a></li>
                    <li><a href="{{ url('/admin/dashboard') }}" class="hover:text-white underline-offset-4 hover:underline">Portal Admin</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-primary-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-primary-200/80">
            <p>&copy; {{ date('Y') }} Klinik Rumah Sakti R4. Sistem Informasi Antrean &amp; Rekam Medis.</p>
            <p>Akses rekam medis dicatat dan dibatasi sesuai peran.</p>
        </div>
    </div>
</footer>

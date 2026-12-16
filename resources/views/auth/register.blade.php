<x-layouts.app title="Daftar Pasien" role="guest">
    <div class="min-h-[calc(100vh-14rem)] flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg space-y-6">
            <div class="space-y-2">
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Registrasi Akun Pasien</h1>
                <p class="text-sm text-slate-700">Lengkapi data diri Anda untuk mendaftar antrean online dan mengakses ringkasan rekam medis.</p>
            </div>

            <x-card>
                <form id="register-form" class="space-y-4" novalidate>
                    <x-input label="Nama Lengkap (sesuai KTP)" name="name" placeholder="Nama lengkap Anda" required />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input label="NIK" name="nik" placeholder="16 digit NIK" required />
                        <x-input label="Tanggal Lahir" name="dob" type="date" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input label="Nomor HP / WhatsApp" name="phone" type="tel" placeholder="0812xxxxxxxx" required />
                        <x-input label="Email" name="email" type="email" placeholder="nama@email.com" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input label="Kata Sandi" name="password" type="password" placeholder="Minimal 8 karakter" required />
                        <x-input label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" placeholder="Ulangi kata sandi" required />
                    </div>

                    <div id="register-error" role="alert" class="hidden p-3 rounded-md bg-rose-50 border border-rose-300 text-xs font-medium text-rose-800"></div>

                    <x-button type="submit" class="w-full" size="lg">Buat Akun Pasien</x-button>
                </form>

                <div class="mt-5 pt-5 border-t border-[#EAE5DC] text-center text-sm text-slate-700">
                    Sudah memiliki akun? <a href="{{ url('/login') }}" class="font-semibold text-primary-800 hover:underline">Masuk di sini</a>
                </div>
            </x-card>
        </div>
    </div>

    <script>
        document.getElementById('register-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('name').value.trim();
            const pw = document.getElementById('password').value;
            const pwc = document.getElementById('password_confirmation').value;
            const err = document.getElementById('register-error');

            if (!name || pw.length < 8) {
                err.textContent = 'Pastikan nama lengkap terisi dan kata sandi minimal 8 karakter.';
                err.classList.remove('hidden');
                return;
            }
            if (pw !== pwc) {
                err.textContent = 'Konfirmasi kata sandi tidak cocok.';
                err.classList.remove('hidden');
                return;
            }
            err.classList.add('hidden');
            window.location.href = '{{ url('/login') }}';
        });
    </script>
</x-layouts.app>

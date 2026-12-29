<x-layouts.app title="Daftar Pasien" role="guest">
    <div class="min-h-[calc(100vh-14rem)] flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg space-y-6">
            <div class="space-y-2">
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Registrasi Akun Pasien</h1>
                <p class="text-sm text-slate-700">Lengkapi data diri Anda untuk mendaftar antrean online dan mengakses ringkasan rekam medis.</p>
            </div>

            <x-card>
                <form id="register-form" method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-4">
                        <x-input label="Nama Lengkap (sesuai KTP)" name="name" :value="old('name')" placeholder="Nama lengkap Anda" required />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input label="NIK" name="nik" :value="old('nik')" placeholder="16 digit NIK" required />
                            <x-input label="Tanggal Lahir" name="dob" type="date" :value="old('dob')" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <x-input label="Nomor HP / WhatsApp" name="phone" type="tel" :value="old('phone')" placeholder="0812xxxxxxxx" required />
                        <x-input label="Email" name="email" type="email" :value="old('email')" placeholder="nama@email.com" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <x-input label="Kata Sandi" name="password" type="password" placeholder="Minimal 8 karakter" required />
                        <x-input label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" placeholder="Ulangi kata sandi" required />
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="p-3 rounded-md bg-rose-50 border border-rose-300 text-xs font-medium text-rose-800 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <x-button type="submit" class="w-full" size="lg">Buat Akun Pasien</x-button>
                </form>

                <div class="mt-5 pt-5 border-t border-[#EAE5DC] text-center text-sm text-slate-700">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-primary-800 hover:underline">Masuk di sini</a>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.app>

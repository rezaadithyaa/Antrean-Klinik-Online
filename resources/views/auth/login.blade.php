<x-layouts.app title="Masuk" role="guest">
    <div class="min-h-[calc(100vh-14rem)] flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md space-y-6">
            <div class="space-y-2">
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Masuk ke Akun Anda</h1>
                <p class="text-sm text-slate-700">Peran akun (Pasien, Dokter, atau Admin) dikenali otomatis dari database setelah Anda masuk.</p>
            </div>

            <x-card>
                <form id="login-form" method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    <x-input label="Email atau Nomor HP" name="identity" type="text" :value="old('identity')" placeholder="nama@email.com atau 0812xxxxxxxx" required />
                    <x-input label="Kata Sandi" name="password" type="password" placeholder="Masukkan kata sandi" required />

                    @if ($errors->any())
                        <div role="alert" class="p-3 rounded-md bg-rose-50 border border-rose-300 text-xs font-medium text-rose-800 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex items-center justify-between text-xs">
                        <label for="remember" class="inline-flex items-center gap-2 text-slate-700 min-h-[36px]">
                            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="rounded border-[#C8C1B4] text-primary-700">
                            <span>Ingat saya</span>
                        </label>
                        <button type="button" data-modal-open="modal-lupa-sandi" class="font-semibold text-primary-800 hover:underline min-h-[36px]">
                            Lupa kata sandi?
                        </button>
                    </div>

                    <div class="pt-2">
                        <x-button type="submit" class="w-full" size="lg">Masuk</x-button>
                    </div>
                </form>

                <div class="mt-5 pt-5 border-t border-[#EAE5DC] text-center text-sm text-slate-700">
                    Pasien baru? <a href="{{ route('register') }}" class="font-semibold text-primary-800 hover:underline">Daftar akun pasien</a>
                </div>
            </x-card>
        </div>
    </div>

    <x-modal id="modal-lupa-sandi" title="Bantuan Reset Kata Sandi">
        <p class="text-sm text-slate-700 leading-relaxed">
            Untuk menjaga keamanan data rekam medis, permintaan reset kata sandi diproses oleh Administrator Klinik di meja pendaftaran atau melalui telepon resmi <strong class="text-ink">(021) 555-0199</strong>.
        </p>
        <div class="mt-5 flex justify-end">
            <x-button type="button" data-modal-close>Mengerti</x-button>
        </div>
    </x-modal>
</x-layouts.app>

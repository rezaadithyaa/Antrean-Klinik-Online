@php
    $currentUser = $user ?? auth()->user();
    $activeRole = in_array($currentUser?->role, ['pasien', 'dokter', 'admin'], true) ? $currentUser->role : 'pasien';
    $displayName = $currentUser?->name ?? 'Pengguna';
    $words = preg_split('/\s+/', trim($displayName)) ?: [];
    $initials = collect($words)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') ?: 'U';
    $photoUrl = null;
    if ($currentUser?->photo) {
        $photoUrl = str_starts_with($currentUser->photo, 'images/')
            ? asset($currentUser->photo)
            : asset('storage/' . $currentUser->photo);
    }
@endphp
<x-layouts.app title="Profil Saya" :role="$activeRole">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-ink">Profil &amp; Keamanan Akun</h1>
            <p class="text-sm text-slate-700 mt-1">Perbarui data diri, foto profil, dan kata sandi akun {{ ucfirst($activeRole) }} Anda.</p>
        </div>

        @if (session('success'))
            <div role="status" class="p-3 rounded-md bg-emerald-50 border border-emerald-300 text-sm font-medium text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="p-3 rounded-md bg-rose-50 border border-rose-300 text-xs font-medium text-rose-800 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-card class="text-center space-y-4 h-fit">
                <div id="avatar-preview-box" class="w-24 h-24 mx-auto rounded-lg bg-primary-700 text-white font-display font-bold text-3xl flex items-center justify-center overflow-hidden">
                    <span id="avatar-initials" class="{{ $photoUrl ? 'hidden' : '' }}">{{ $initials }}</span>
                    <img id="avatar-img" src="{{ $photoUrl ?? '' }}" alt="Foto profil {{ $displayName }}" class="{{ $photoUrl ? '' : 'hidden' }} w-full h-full object-cover" width="96" height="96">
                </div>
                <div>
                    <div class="font-display font-bold text-base text-ink">{{ $displayName }}</div>
                    <div class="text-xs text-slate-600 mt-0.5">Peran: {{ ucfirst($activeRole) }}</div>
                </div>
                <form method="POST" action="{{ route('profil.photo') }}" enctype="multipart/form-data" class="space-y-2">
                    @csrf
                    <label for="avatar-upload" class="inline-flex items-center justify-center px-4 min-h-[40px] rounded-md border border-[#C8C1B4] text-xs font-semibold text-ink hover:bg-stone-soft cursor-pointer">
                        Pilih Foto Profil
                        <input id="avatar-upload" name="photo" type="file" accept="image/*" class="sr-only">
                    </label>
                    <x-button id="avatar-save-btn" type="submit" size="sm" class="hidden w-full">Simpan Foto</x-button>
                </form>
            </x-card>

            <div class="md:col-span-2 space-y-6">
                <x-card>
                    <h2 class="font-display font-bold text-lg text-ink mb-4">Data Diri</h2>
                    <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <x-input label="Nama Lengkap" name="name" :value="old('name', $displayName)" required />
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input label="Email" name="email" type="email" :value="old('email', $currentUser?->email)" required />
                            <x-input label="Nomor HP" name="phone" :value="old('phone', $currentUser?->patient?->phone)" />
                        </div>
                        <x-input label="Alamat" name="address" type="textarea" rows="2">{{ old('address', $currentUser?->patient?->address) }}</x-input>
                        <div class="flex justify-end">
                            <x-button type="submit">Simpan Perubahan</x-button>
                        </div>
                    </form>
                </x-card>

                <x-card>
                    <h2 class="font-display font-bold text-lg text-ink mb-4">Ubah Kata Sandi</h2>
                    <form method="POST" action="{{ route('profil.password') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <x-input label="Kata Sandi Saat Ini" name="current_password" type="password" required />
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input label="Kata Sandi Baru" name="new_password" type="password" required />
                            <x-input label="Konfirmasi Kata Sandi Baru" name="new_password_confirmation" type="password" required />
                        </div>
                        <div class="flex justify-end">
                            <x-button type="submit" variant="secondary">Perbarui Kata Sandi</x-button>
                        </div>
                    </form>
                </x-card>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('avatar-upload').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (evt) {
                const img = document.getElementById('avatar-img');
                img.src = evt.target.result;
                img.classList.remove('hidden');
                document.getElementById('avatar-initials').classList.add('hidden');
                document.getElementById('avatar-save-btn').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
</x-layouts.app>

@props([
    'title' => 'Klinik Rumah Sakti R4',
    'role' => 'guest',
    'hideFooter' => false,
    'hideNavbar' => false,
])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Klinik Rumah Sakti R4</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-paper text-ink antialiased selection:bg-primary-100 selection:text-primary-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-primary-700 focus:text-white focus:rounded-md focus:font-semibold">
        Lewati ke konten utama
    </a>

    @unless($hideNavbar)
        <x-navbar :role="$role" />
    @endunless

    @if(in_array($role, ['pasien', 'dokter', 'admin']) && !$hideNavbar)
        {{-- Workspace Shell for Signed-in Portals --}}
        <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Left Rail Navigation --}}
                <aside class="hidden lg:block lg:col-span-3 sticky top-24 space-y-6 no-print" aria-label="Menu Portal">
                    @php
                        $railLinks = match ($role) {
                            'pasien' => [
                                ['label' => 'Dashboard Antrean', 'href' => url('/pasien/dashboard'), 'active' => request()->is('pasien/dashboard')],
                                ['label' => 'Daftar Antrean Baru', 'href' => url('/pasien/daftar-antrean'), 'active' => request()->is('pasien/daftar-antrean')],
                                ['label' => 'Riwayat & Rekam Medis', 'href' => url('/pasien/riwayat'), 'active' => request()->is('pasien/riwayat')],
                                ['label' => 'Profil & Sandi', 'href' => url('/profil?role=pasien'), 'active' => request()->is('profil')],
                            ],
                            'dokter' => [
                                ['label' => 'Verifikasi Keluhan', 'href' => url('/dokter/dashboard'), 'active' => request()->is('dokter/dashboard')],
                                ['label' => 'Pemeriksaan & Resep', 'href' => url('/dokter/pemeriksaan'), 'active' => request()->is('dokter/pemeriksaan')],
                                ['label' => 'Profil & Sandi', 'href' => url('/profil?role=dokter'), 'active' => request()->is('profil')],
                            ],
                            'admin' => [
                                ['label' => 'Ringkasan Operasional', 'href' => url('/admin/dashboard'), 'active' => request()->is('admin/dashboard')],
                                ['label' => 'Panggilan Antrean & Resep', 'href' => url('/admin/antrean'), 'active' => request()->is('admin/antrean')],
                                ['label' => 'Akun, Poli & Jadwal', 'href' => url('/admin/kelola-data'), 'active' => request()->is('admin/kelola-data')],
                                ['label' => 'Inventory Obat', 'href' => url('/admin/inventory'), 'active' => request()->is('admin/inventory')],
                                ['label' => 'Konten Edukasi', 'href' => url('/admin/edukasi'), 'active' => request()->is('admin/edukasi')],
                                ['label' => 'Profil & Sandi', 'href' => url('/profil?role=admin'), 'active' => request()->is('profil')],
                            ],
                        };
                    @endphp
                    <div class="bg-white rounded-xl border border-[#DDD6CA] p-3 space-y-1">
                        <div class="px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Portal {{ ucfirst($role) }}
                        </div>
                        @foreach($railLinks as $item)
                            <a href="{{ $item['href'] }}"
                               class="flex items-center justify-between px-3.5 min-h-[44px] rounded-lg text-sm font-medium transition-colors {{ $item['active'] ? 'bg-primary-800 text-white font-semibold' : 'text-slate-700 hover:bg-stone-soft hover:text-ink' }}">
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="rounded-xl bg-primary-900 text-primary-100 p-5 space-y-2">
                        <div class="text-xs font-semibold text-primary-200">Layar Publik</div>
                        <p class="text-sm font-medium text-white">Pantau panggilan antrean seluruh poli secara langsung.</p>
                        <a href="{{ url('/ruang-tunggu') }}" class="inline-block pt-1 text-xs font-semibold text-white underline underline-offset-4 hover:text-primary-200">
                            Buka Layar Ruang Tunggu
                        </a>
                    </div>
                </aside>

                <main id="main-content" class="lg:col-span-9 min-w-0">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>
    @endif

    @unless($hideFooter)
        <x-footer />
    @endunless

    <div id="toast-container" aria-live="polite" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none [&>*]:pointer-events-auto no-print"></div>
</body>
</html>

@props(['role' => 'guest'])

@php
    $navLinks = match ($role) {
        'pasien' => [
            ['label' => 'Dashboard', 'href' => url('/pasien/dashboard'), 'active' => request()->is('pasien/dashboard')],
            ['label' => 'Daftar Antrean', 'href' => url('/pasien/daftar-antrean'), 'active' => request()->is('pasien/daftar-antrean')],
            ['label' => 'Riwayat Medis', 'href' => url('/pasien/riwayat'), 'active' => request()->is('pasien/riwayat')],
            ['label' => 'Edukasi', 'href' => url('/edukasi'), 'active' => request()->is('edukasi*')],
        ],
        'dokter' => [
            ['label' => 'Verifikasi Keluhan', 'href' => url('/dokter/dashboard'), 'active' => request()->is('dokter/dashboard')],
            ['label' => 'Pemeriksaan & Resep', 'href' => url('/dokter/pemeriksaan'), 'active' => request()->is('dokter/pemeriksaan')],
            ['label' => 'Ruang Tunggu', 'href' => url('/ruang-tunggu'), 'active' => request()->is('ruang-tunggu')],
        ],
        'admin' => [
            ['label' => 'Operasional', 'href' => url('/admin/dashboard'), 'active' => request()->is('admin/dashboard')],
            ['label' => 'Antrean & Resep', 'href' => url('/admin/antrean'), 'active' => request()->is('admin/antrean')],
            ['label' => 'Akun & Jadwal', 'href' => url('/admin/kelola-data'), 'active' => request()->is('admin/kelola-data')],
            ['label' => 'Inventory', 'href' => url('/admin/inventory'), 'active' => request()->is('admin/inventory')],
        ],
        default => [
            ['label' => 'Layanan', 'href' => url('/#layanan'), 'active' => false],
            ['label' => 'Jadwal Dokter', 'href' => url('/#jadwal-dokter'), 'active' => false],
            ['label' => 'Edukasi', 'href' => url('/edukasi'), 'active' => request()->is('edukasi*')],
            ['label' => 'Ruang Tunggu', 'href' => url('/ruang-tunggu'), 'active' => request()->is('ruang-tunggu')],
            ['label' => 'Daftar Pasien', 'href' => url('/register'), 'active' => request()->is('register')],
        ],
    };

    $authUser = auth()->user();
    $userProfile = null;
    if ($authUser) {
        $words = preg_split('/\s+/', trim($authUser->name)) ?: [];
        $initials = collect($words)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'U';

        $subtitle = match ($authUser->role) {
            'pasien' => $authUser->patient ? 'RM-' . str_pad((string) $authUser->patient->id, 6, '0', STR_PAD_LEFT) : 'Pasien',
            'dokter' => $authUser->doctor?->polyclinic?->name ?? 'Dokter',
            'admin' => 'Admin Klinik',
            default => ucfirst($authUser->role),
        };

        $userProfile = [
            'name' => $authUser->name,
            'subtitle' => $subtitle,
            'initials' => $initials,
        ];
    } elseif ($role !== 'guest') {
        $userProfile = match ($role) {
            'pasien' => ['name' => 'Pasien', 'subtitle' => '-', 'initials' => 'P'],
            'dokter' => ['name' => 'Dokter', 'subtitle' => '-', 'initials' => 'D'],
            'admin' => ['name' => 'Admin Klinik', 'subtitle' => '-', 'initials' => 'A'],
            default => null,
        };
    }
@endphp

<header class="sticky top-0 z-40 bg-white border-b border-[#E6E1D6] no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-6">
            {{-- Left: Clean Brand Wordmark matching reference --}}
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-display font-bold text-lg sm:text-xl text-primary-700 hover:text-primary-800 transition-colors shrink-0">
                <img src="{{ asset('images/logo-r4.svg') }}" alt="" aria-hidden="true" width="36" height="36" class="w-8 h-8 sm:w-9 sm:h-9 shrink-0" />
                Rumah Sakti R4
            </a>

            {{-- Right: Nav links + Masuk button grouped on the right --}}
            <div class="hidden lg:flex items-center gap-6">
                <nav class="flex items-center gap-1" aria-label="Navigasi Utama">
                    @foreach($navLinks as $link)
                        <a href="{{ $link['href'] }}"
                           class="px-3 min-h-[40px] inline-flex items-center rounded-md text-sm font-medium transition-colors {{ $link['active'] ? 'text-primary-800 font-semibold' : 'text-slate-600 hover:text-ink' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                @if($role === 'guest' && !auth()->check())
                    <a href="{{ route('login') }}"
                       class="px-5 min-h-[40px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-primary-700 text-white hover:bg-primary-800 transition-colors">
                        Masuk
                    </a>
                @elseif($role === 'guest' && auth()->check())
                    @php
                        $authUser = auth()->user();
                        $dashboardUrl = match ($authUser->role) {
                            'admin' => route('admin.dashboard'),
                            'dokter' => route('dokter.dashboard'),
                            default => route('pasien.dashboard'),
                        };
                    @endphp
                    <div class="flex items-center gap-2">
                        <a href="{{ $dashboardUrl }}"
                           class="px-4 min-h-[40px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-primary-700 text-white hover:bg-primary-800 transition-colors">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="px-4 min-h-[40px] inline-flex items-center justify-center rounded-lg text-sm font-semibold border border-[#D4CEC2] text-slate-700 hover:bg-stone-soft hover:text-ink transition-colors">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="relative">
                        <button type="button" data-dropdown-toggle="user-profile-menu" aria-expanded="false"
                                class="flex items-center gap-2.5 pl-2 pr-3 min-h-[40px] rounded-lg border border-[#D4CEC2] bg-paper hover:bg-stone-soft transition-colors">
                            <span class="w-7 h-7 rounded bg-primary-700 text-white font-display font-bold text-xs flex items-center justify-center">
                                {{ $userProfile['initials'] }}
                            </span>
                            <span class="text-left">
                                <span class="text-xs font-semibold text-ink block leading-none">{{ $userProfile['name'] }}</span>
                                <span class="text-[11px] text-slate-600 block mt-0.5">{{ $userProfile['subtitle'] }}</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-500" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="user-profile-menu" data-dropdown-menu class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-[#DDD6CA] py-1.5 z-50">
                            <a href="{{ url('/profil?role=' . $role) }}" class="block px-4 py-2.5 text-sm text-ink hover:bg-stone-soft">Profil &amp; Kata Sandi</a>
                            <a href="{{ url('/') }}" class="block px-4 py-2.5 text-sm text-ink hover:bg-stone-soft">Beranda Publik</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2.5 text-sm text-accent-700 font-semibold hover:bg-accent-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Mobile Menu Button --}}
            <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-label="Buka atau tutup menu navigasi"
                    class="lg:hidden inline-flex items-center gap-2 px-3 min-h-[44px] rounded-md border border-[#D4CEC2] bg-white text-sm font-semibold text-ink hover:bg-stone-soft transition-colors">
                <svg data-mobile-icon-open class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg data-mobile-icon-close class="w-5 h-5 hidden" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Collapsible Drawer --}}
    <div data-mobile-menu class="hidden lg:hidden border-t border-[#E6E1D6] bg-white px-4 py-4 space-y-2">
        @foreach($navLinks as $link)
            <a href="{{ $link['href'] }}"
               class="flex items-center min-h-[44px] px-3.5 rounded-md text-sm font-medium {{ $link['active'] ? 'bg-primary-50 text-primary-800 font-semibold' : 'text-ink hover:bg-stone-soft' }}">
                {{ $link['label'] }}
            </a>
        @endforeach

        <div class="pt-3 border-t border-[#E6E1D6] flex gap-2">
            @if($role === 'guest' && !auth()->check())
                <a href="{{ route('login') }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-primary-700 text-white">Masuk</a>
            @elseif($role === 'guest' && auth()->check())
                <a href="{{ $dashboardUrl }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-primary-700 text-white">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-accent-600 text-white">Keluar</button>
                </form>
            @else
                <a href="{{ url('/profil?role=' . $role) }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center rounded-lg text-sm font-semibold border border-[#C8C1B4] text-ink bg-white">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center rounded-lg text-sm font-semibold bg-accent-600 text-white">Keluar</button>
                </form>
            @endif
        </div>
    </div>
</header>

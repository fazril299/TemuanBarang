@php
    $user = auth()->user();
    $isAdminArea = request()->routeIs('admin.*');
@endphp

<header class="sticky top-0 z-40 bg-white border-b border-warmborder">
    <div class="max-w-7xl mx-auto px-6 md:px-12 h-[68px] flex items-center justify-between gap-6">

        {{-- Brand & Logo SMK Wikrama --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <img src="{{ asset('images/logo-wikrama.png') }}" alt="SMK Wikrama Kota Bogor" class="w-9 h-9 rounded-full object-cover border border-warmborder">
            <div class="flex items-baseline gap-2">
                <span class="text-2xl tracking-tight text-forest leading-none">
                    <strong class="font-bold">temu</strong><span class="font-normal">barang</span>
                </span>
                <span class="hidden lg:inline-block text-[10px] font-semibold tracking-wider text-sage uppercase">
                    / {{ $isAdminArea ? 'RUANG ADMIN' : 'BARANG SEKOLAH' }}
                </span>
            </div>
        </a>

        {{-- Navigation Links --}}
        <nav class="hidden md:flex items-center gap-7 text-[13px]">
            @if ($isAdminArea)
                <a href="{{ route('admin.dashboard') }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('admin.dashboard') ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Klaim &amp; Verifikasi
                    @if (request()->routeIs('admin.dashboard'))
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                <a href="{{ route('admin.analytics.index') }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('admin.analytics.*') ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Penyaluran &amp; Analitik
                    @if (request()->routeIs('admin.analytics.*'))
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                <a href="{{ route('admin.master.index') }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('admin.master.*') ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Data Master
                    @if (request()->routeIs('admin.master.*'))
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                <a href="{{ route('home') }}" class="font-medium text-sage hover:text-forest py-5">
                    Lihat Beranda Publik
                </a>
            @else
                <a href="{{ route('home') }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('home') ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Beranda
                    @if (request()->routeIs('home'))
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                <a href="{{ route('reports.index', ['type' => 'lost']) }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('reports.index') && request('type') === 'lost' ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Barang hilang
                    @if (request()->routeIs('reports.index') && request('type') === 'lost')
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                <a href="{{ route('reports.index', ['type' => 'found']) }}"
                   class="relative py-5 transition-colors {{ request()->routeIs('reports.index') && request('type') === 'found' ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                    Barang temuan
                    @if (request()->routeIs('reports.index') && request('type') === 'found')
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                    @endif
                </a>
                @auth
                    <a href="{{ route('my.activities') }}"
                       class="relative py-5 transition-colors {{ request()->routeIs('my.activities') ? 'font-semibold text-forest' : 'font-medium text-sage hover:text-forest' }}">
                        Laporan saya
                        @if (request()->routeIs('my.activities'))
                            <span class="absolute bottom-3 left-1/2 -translate-x-1/2 w-6 h-[2px] bg-terracotta"></span>
                        @endif
                    </a>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-terracotta hover:underline py-5">
                            Ruang Admin →
                        </a>
                    @endif
                @endauth
            @endif
        </nav>

        {{-- Right Auth / User Pill --}}
        <div class="flex items-center gap-3 shrink-0">
            @auth
                <a href="{{ route('profile.show') }}"
                   title="Lihat &amp; kelola profil"
                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg transition-colors {{ request()->routeIs('profile.*') ? 'bg-linen ring-1 ring-warmborder' : 'hover:bg-linen' }}">
                    <div class="w-7 h-7 rounded-full bg-forest text-white text-[11px] font-semibold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-semibold text-forest">{{ $user->name }}</p>
                        <p class="text-[10px] text-sage">
                            {{ $user->identity_label ?? ($user->nis ? ucfirst($user->role) . ' • NIS ' . $user->nis : ucfirst($user->role)) }}
                        </p>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="ml-1 px-3 py-1.5 rounded-md border border-warmborder text-[11px] font-medium text-sage hover:text-forest hover:bg-linen transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</header>

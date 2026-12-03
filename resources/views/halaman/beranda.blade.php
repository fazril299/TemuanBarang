{{-- Halaman Beranda (/) -> HomeController@index --}}
@extends('layouts.utama')

@section('title', 'TemuBarang — Sistem Informasi Kehilangan & Temuan SMK Wikrama')

@section('content')
<div class="space-y-8">

    {{-- HERO SECTION (Linen Seamless Editorial) --}}
    <section class="pt-2 pb-4 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-4">
            <p class="text-[10px] font-bold tracking-widest text-sage uppercase">
                PLATFORM TERPUSAT BARANG SEKOLAH • SMK WIKRAMA KOTA BOGOR
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-forest tracking-tight leading-tight">
                Kehilangan Barang di Sekolah?<br>
                Temukan &amp; Klaim Kembali.
            </h1>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('reports.create', ['type' => 'lost']) }}"
                   class="px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity">
                    + Buat Laporan Kehilangan
                </a>
                <a href="{{ route('reports.create', ['type' => 'found']) }}"
                   class="px-5 py-2.5 rounded-md bg-white border border-warmborder text-forest text-xs font-semibold hover:bg-white/70 transition-colors">
                    + Buat Laporan Temuan
                </a>
            </div>
        </div>

        <div class="lg:col-span-4 lg:pt-6 space-y-3 text-xs text-sage leading-relaxed">
            <p>
                Sistem pencatatan resmi untuk barang hilang dan temuan di lingkungan SMK Wikrama. Transparan, terverifikasi petugas BK/osis, dan serah terima akurat.
            </p>
            <div class="flex items-center gap-2 text-[11px] font-medium text-forest">
                <span class="w-2 h-2 rounded-full bg-wikrama-gold"></span>
                <span>Semua kategori: Tumbler • Jaket • Alat Tulis • Elektronik</span>
            </div>
        </div>
    </section>

    {{-- 4-COLUMN RINGKASAN METRIK (Single White Card with Dividers) --}}
    <section class="bg-white rounded-lg border border-warmborder grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-warmborder">
        <div class="p-5 space-y-1.5">
            <p class="text-[11px] font-medium text-sage">Total Laporan Aktif</p>
            <div class="flex items-baseline gap-2.5">
                <span class="text-2xl font-bold text-forest">{{ $stats['active_reports'] }}</span>
                <span class="text-[11px] text-sage">Tersedia di papan</span>
            </div>
        </div>
        <div class="p-5 space-y-1.5">
            <p class="text-[11px] font-medium text-sage">Barang Temuan Diamankan</p>
            <div class="flex items-baseline gap-2.5">
                <span class="text-2xl font-bold text-forest">{{ $stats['secured_found'] }}</span>
                <span class="text-[11px] text-sage">Di Ruang Admin / BK</span>
            </div>
        </div>
        <div class="p-5 space-y-1.5">
            <p class="text-[11px] font-medium text-sage">Berhasil Dikembalikan</p>
            <div class="flex items-baseline gap-2.5">
                <span class="text-2xl font-bold text-wikrama-gold">{{ $stats['returned_count'] }}</span>
                <span class="text-[11px] text-sage">Serah terima selesai</span>
            </div>
        </div>
        <div class="p-5 space-y-1.5">
            <p class="text-[11px] font-medium text-sage">Klaim Butuh Verifikasi</p>
            <div class="flex items-baseline gap-2.5">
                <span class="text-2xl font-bold text-terracotta">{{ $stats['pending_claims'] }}</span>
                <span class="text-[11px] text-sage">Menunggu Admin</span>
            </div>
        </div>
    </section>

    {{-- PAPAN BARANG SEKOLAH (Filter Tabs + Search Input + Grid) --}}
    <section class="space-y-5 pt-2">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-forest">Papan barang sekolah</h2>
                <p class="text-xs text-sage">Diverifikasi oleh tim tata tertib &amp; petugas Lost and Found</p>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-md text-xs font-semibold transition-colors {{ ! request('type') ? 'bg-forest text-white' : 'bg-white border border-warmborder text-sage hover:text-forest' }}">
                    Semua laporan
                </a>
                <a href="{{ route('home', ['type' => 'found']) }}"
                   class="px-4 py-2 rounded-md text-xs font-semibold transition-colors {{ request('type') === 'found' ? 'bg-forest text-white' : 'bg-white border border-warmborder text-sage hover:text-forest' }}">
                    Ditemukan
                </a>
                <a href="{{ route('home', ['type' => 'lost']) }}"
                   class="px-4 py-2 rounded-md text-xs font-semibold transition-colors {{ request('type') === 'lost' ? 'bg-forest text-white' : 'bg-white border border-warmborder text-sage hover:text-forest' }}">
                    Kehilangan
                </a>
            </div>

            <form action="{{ route('home') }}" method="GET" class="flex items-center gap-2 w-full md:w-80">
                @if (request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang atau lokasi..."
                       class="flex-1 px-3.5 py-2 rounded-md bg-white border border-warmborder text-xs text-forest outline-none focus:border-forest">
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        {{-- Cards Grid --}}
        @if ($reports->isEmpty())
            <div class="bg-white rounded-lg border border-warmborder p-12 text-center space-y-2">
                <p class="text-sm font-semibold text-forest">Belum ada laporan yang sesuai pencarian.</p>
                <p class="text-xs text-sage">Coba reset filter atau buat laporan baru jika kamu menemukan/kehilangan barang.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($reports as $report)
                    <x-kartu-barang :report="$report" />
                @endforeach
            </div>

            <div class="pt-2 flex justify-between items-center text-xs text-sage">
                <span>Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} laporan aktif</span>
                <a href="{{ route('reports.index') }}" class="font-semibold text-terracotta hover:underline">
                    Jelajahi Katalog Lengkap →
                </a>
            </div>
        @endif
    </section>

</div>
@endsection

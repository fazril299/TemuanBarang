{{-- Halaman Katalog Barang Hilang & Barang Temuan (/laporan) -> ReportController@index --}}
@extends('layouts.utama')

@section('title', 'Katalog Barang — TemuBarang')

@section('content')
<div class="space-y-6">

    {{-- Header & Filter Box --}}
    <div class="bg-white rounded-lg border border-warmborder p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold tracking-wider text-sage uppercase">KATALOG PENCARIAN LENGKAP</p>
                <h1 class="text-xl font-bold text-forest">Eksplorasi Barang Hilang &amp; Temuan</h1>
            </div>
            <a href="{{ route('reports.create') }}" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 self-start">
                + Buat Laporan Baru
            </a>
        </div>

        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-4 border-t border-warmborder">
            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Kata Kunci</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama atau ciri barang..."
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Jenis Laporan</label>
                <select name="type" class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="">Semua Tipe</option>
                    <option value="found" @selected(request('type') === 'found')>Barang Temuan</option>
                    <option value="lost" @selected(request('type') === 'lost')>Barang Kehilangan</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Kategori Barang</label>
                <select name="category_id" class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Ruangan / Area</label>
                <select name="room_id" class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="">Semua Ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((string) request('room_id') === (string) $room->id)>{{ $room->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-md border border-warmborder text-xs font-medium text-sage hover:text-forest">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Grid Hasil --}}
    @if ($reports->isEmpty())
        <div class="bg-white rounded-lg border border-warmborder p-12 text-center space-y-2">
            <p class="text-sm font-semibold text-forest">Tidak ditemukan barang sesuai filter.</p>
            <p class="text-xs text-sage">Silakan ubah kata kunci atau reset filter pencarian.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($reports as $report)
                <x-kartu-barang :report="$report" />
            @endforeach
        </div>

        <div class="pt-4">
            {{ $reports->links() }}
        </div>
    @endif

</div>
@endsection

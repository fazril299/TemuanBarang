{{-- Halaman Form Edit Laporan (/laporan/{id}/edit) -> ReportController@edit --}}
@extends('layouts.utama')

@section('title', 'Edit Laporan — TemuBarang')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('reports.show', $report) }}" class="text-xs font-medium text-sage hover:text-forest">
            ← Kembali ke detail laporan
        </a>
        <h1 class="text-2xl font-bold text-forest mt-2">Edit Laporan Barang</h1>
        <p class="text-xs text-sage">Perbarui informasi laporan Anda (dilindungi otorisasi pemilik &amp; audit trail).</p>
    </div>

    <form action="{{ route('reports.update', $report) }}" method="POST"
          class="bg-white rounded-lg border border-warmborder p-7 space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-1.5">
            <label for="item_name" class="block text-[11px] font-semibold text-forest">Nama / Merk Barang *</label>
            <input id="item_name" name="item_name" type="text" value="{{ old('item_name', $report->item_name) }}" required
                   class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="category_id" class="block text-[11px] font-semibold text-forest">Kategori Barang *</label>
                <select id="category_id" name="category_id" required
                        class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $report->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="report_date" class="block text-[11px] font-semibold text-forest">Tanggal Kejadian *</label>
                <input id="report_date" name="report_date" type="date" value="{{ old('report_date', $report->report_date->format('Y-m-d')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="room_id" class="block text-[11px] font-semibold text-forest">Ruangan / Area Sekolah</label>
                <select id="room_id" name="room_id"
                        class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="">Pilih Area / Ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((string) old('room_id', $report->room_id) === (string) $room->id)>
                            {{ $room->name }} ({{ $room->description }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="location" class="block text-[11px] font-semibold text-forest">Detail Titik Lokasi *</label>
                <input id="location" name="location" type="text" value="{{ old('location', $report->location) }}" required
                       class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>
        </div>

        @if ($report->type === 'found')
            <div class="space-y-1.5 p-4 rounded-md bg-wikrama-light border border-wikrama-gold/30">
                <label for="storage_location" class="block text-[11px] font-semibold text-wikrama-dark">
                    Lokasi Penyimpanan Barang Saat Ini
                </label>
                <input id="storage_location" name="storage_location" type="text" value="{{ old('storage_location', $report->storage_location) }}"
                       class="w-full px-3.5 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>
        @endif

        <div class="space-y-1.5">
            <label for="description" class="block text-[11px] font-semibold text-forest">Deskripsi Ciri Fisik Barang</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">{{ old('description', $report->description) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('reports.show', $report) }}" class="px-4 py-2 rounded-md border border-warmborder text-xs font-medium text-sage">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

{{-- Halaman Admin: Data Master Kategori & Ruangan (/admin/data-master) -> Admin\MasterDataController@index --}}
@extends('layouts.utama')

@section('title', 'CRUD Data Master — TemuBarang SMK Wikrama')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">OPERASIONAL / CRUD DATA MASTER</p>
            <h1 class="text-2xl font-bold text-forest">Kelola Data Master Kategori &amp; Ruangan</h1>
            <p class="text-xs text-sage">Tambah, ubah, dan hapus daftar jenis barang serta ruangan hotspot sekolah.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-md bg-white border border-warmborder text-xs font-semibold text-forest hover:bg-white/70 self-start">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

        {{-- ==================== DATA MASTER KATEGORI ==================== --}}
        <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
            <div class="p-6 border-b border-warmborder flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-forest">Master Kategori Barang</h2>
                    <p class="text-[11px] text-sage">Total {{ $categories->count() }} kategori terdaftar</p>
                </div>
                <span class="px-2.5 py-1 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold">
                    CATEGORIES
                </span>
            </div>

            {{-- Form Tambah Kategori (Create) --}}
            <form action="{{ route('admin.categories.store') }}" method="POST" class="p-5 bg-linen/60 border-b border-warmborder space-y-3">
                @csrf
                <p class="text-[11px] font-bold text-forest uppercase tracking-wider">+ Tambah Kategori Baru</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <input type="text" name="name" required placeholder="Nama kategori (misal: Aksesoris)"
                           class="px-3 py-2 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                    <input type="text" name="description" placeholder="Deskripsi singkat..."
                           class="px-3 py-2 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Simpan Kategori
                </button>
            </form>

            {{-- Tabel Kategori (Read, Update, Delete) --}}
            <div class="divide-y divide-warmborder">
                @forelse ($categories as $category)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-linen/40 text-xs">
                        <div class="space-y-0.5 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-forest truncate">{{ $category->name }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-linen border border-warmborder text-[10px] text-sage">
                                    {{ $category->reports_count }} laporan
                                </span>
                            </div>
                            <p class="text-[11px] text-sage truncate">{{ $category->description ?: 'Tanpa deskripsi' }}</p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button"
                                    onclick="openEditCategoryModal(this)"
                                    data-action="{{ route('admin.categories.update', $category) }}"
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}"
                                    class="px-3 py-1.5 rounded border border-warmborder bg-white text-forest font-semibold text-[11px] hover:border-forest cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded border border-[#FECDD3] bg-[#FFF1F2] text-terracotta font-semibold text-[11px] hover:opacity-80 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-xs text-sage text-center">Belum ada kategori barang.</p>
                @endforelse
            </div>
        </section>

        {{-- ==================== DATA MASTER RUANGAN ==================== --}}
        <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
            <div class="p-6 border-b border-warmborder flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-forest">Master Ruangan &amp; Area Sekolah</h2>
                    <p class="text-[11px] text-sage">Total {{ $rooms->count() }} lokasi hotspot terdaftar</p>
                </div>
                <span class="px-2.5 py-1 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold">
                    ROOMS
                </span>
            </div>

            {{-- Form Tambah Ruangan (Create) --}}
            <form action="{{ route('admin.rooms.store') }}" method="POST" class="p-5 bg-linen/60 border-b border-warmborder space-y-3">
                @csrf
                <p class="text-[11px] font-bold text-forest uppercase tracking-wider">+ Tambah Ruangan / Area Baru</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <input type="text" name="name" required placeholder="Nama ruangan (misal: Lab RPL 1)"
                           class="px-3 py-2 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                    <input type="text" name="description" placeholder="Gedung / Lantai (misal: Gedung B Lt. 2)"
                           class="px-3 py-2 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 cursor-pointer">
                    Simpan Ruangan
                </button>
            </form>

            {{-- Tabel Ruangan (Read, Update, Delete) --}}
            <div class="divide-y divide-warmborder">
                @forelse ($rooms as $room)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-linen/40 text-xs">
                        <div class="space-y-0.5 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-forest truncate">{{ $room->name }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-linen border border-warmborder text-[10px] text-sage">
                                    {{ $room->reports_count }} laporan
                                </span>
                            </div>
                            <p class="text-[11px] text-sage truncate">{{ $room->description ?: 'Area sekolah' }}</p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button"
                                    onclick="openEditRoomModal(this)"
                                    data-action="{{ route('admin.rooms.update', $room) }}"
                                    data-name="{{ $room->name }}"
                                    data-area="{{ $room->description }}"
                                    class="px-3 py-1.5 rounded border border-warmborder bg-white text-forest font-semibold text-[11px] hover:border-forest cursor-pointer">
                                Edit
                            </button>

                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                                  onsubmit="return confirm('Hapus ruangan ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded border border-[#FECDD3] bg-[#FFF1F2] text-terracotta font-semibold text-[11px] hover:opacity-80 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-xs text-sage text-center">Belum ada ruangan sekolah.</p>
                @endforelse
            </div>
        </section>

    </div>
</div>

{{-- Modal Edit Kategori --}}
<div id="editCategoryModal" class="hidden fixed inset-0 z-50 bg-forest/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-lg border border-warmborder max-w-md w-full p-6 space-y-4">
        <h3 class="text-base font-bold text-forest">Edit Kategori Barang</h3>
        <form id="editCategoryForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Nama Kategori *</label>
                <input id="editCategoryName" type="text" name="name" required
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Deskripsi</label>
                <input id="editCategoryDesc" type="text" name="description"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editCategoryModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-warmborder text-xs text-sage cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">Perbarui</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Ruangan --}}
<div id="editRoomModal" class="hidden fixed inset-0 z-50 bg-forest/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-lg border border-warmborder max-w-md w-full p-6 space-y-4">
        <h3 class="text-base font-bold text-forest">Edit Ruangan Sekolah</h3>
        <form id="editRoomForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Nama Ruangan *</label>
                <input id="editRoomName" type="text" name="name" required
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-forest mb-1">Gedung / Lantai</label>
                <input id="editRoomArea" type="text" name="description"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editRoomModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-warmborder text-xs text-sage cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditCategoryModal(btn) {
        document.getElementById('editCategoryForm').action = btn.dataset.action;
        document.getElementById('editCategoryName').value = btn.dataset.name || '';
        document.getElementById('editCategoryDesc').value = btn.dataset.description || '';
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }

    function openEditRoomModal(btn) {
        document.getElementById('editRoomForm').action = btn.dataset.action;
        document.getElementById('editRoomName').value = btn.dataset.name || '';
        document.getElementById('editRoomArea').value = btn.dataset.area || '';
        document.getElementById('editRoomModal').classList.remove('hidden');
    }
</script>
@endpush

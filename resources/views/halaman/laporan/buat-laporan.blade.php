{{-- Halaman Form Buat Laporan (/laporan/buat) -> ReportController@create --}}
@extends('layouts.utama')

@section('title', 'Buat Laporan — TemuBarang')

@section('content')
<div class="space-y-6">

    <div>
        <a href="{{ route('home') }}" class="text-xs font-medium text-sage hover:text-forest">
            ← Kembali ke papan barang
        </a>
        <h1 class="text-2xl font-bold text-forest mt-2">Buat Laporan Baru</h1>
        <p class="text-xs text-sage">Lengkapi informasi barang dan unggah foto agar mudah dicocokkan oleh sistem.</p>
    </div>

    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        {{-- Kolom Kiri: Data Laporan (Tabel Reports, Categories, Rooms) --}}
        <div class="lg:col-span-7 bg-white rounded-lg border border-warmborder p-7 space-y-5">

            {{-- Toggle Tipe Laporan & ID Unik Tersembunyi (Backend Only) --}}
            <input type="hidden" name="type" id="reportTypeInput" value="{{ old('type', $defaultType) }}">
            <input type="hidden" name="linked_report_code" value="{{ old('linked_report_code', $sourceReport?->unique_code) }}">
            <div class="grid grid-cols-2 gap-3">
                <button type="button" id="btnTypeLost" onclick="setReportType('lost')"
                        class="py-2.5 px-4 rounded-md text-xs font-semibold transition-colors cursor-pointer">
                    ● Saya Kehilangan Barang
                </button>
                <button type="button" id="btnTypeFound" onclick="setReportType('found')"
                        class="py-2.5 px-4 rounded-md text-xs font-semibold transition-colors cursor-pointer">
                    ○ Saya Menemukan Barang
                </button>
            </div>

            <div class="space-y-1.5">
                <label for="item_name" class="block text-[11px] font-semibold text-forest">Nama / Merk Barang *</label>
                <input id="item_name" name="item_name" type="text" value="{{ old('item_name', $sourceReport?->item_name) }}" required
                       placeholder="Contoh: Botol Minum Corkcicle Canteen / Jam Casio Hitam"
                       class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="category_id" class="block text-[11px] font-semibold text-forest">Kategori Barang *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('category_id', $sourceReport?->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="report_date" class="block text-[11px] font-semibold text-forest">Tanggal Kejadian *</label>
                    <input id="report_date" name="report_date" type="date" value="{{ old('report_date', date('Y-m-d')) }}" required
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
                            <option value="{{ $room->id }}" @selected((string) old('room_id', $sourceReport?->room_id) === (string) $room->id)>
                                {{ $room->name }} ({{ $room->description }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="location" class="block text-[11px] font-semibold text-forest">Detail Titik Lokasi *</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $sourceReport?->location) }}" required
                           placeholder="Contoh: Meja guru baris belakang"
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                </div>
            </div>

            {{-- Field Kondisional Khusus Barang Temuan --}}
            <div id="storageLocationField" class="space-y-1.5 p-4 rounded-md bg-wikrama-light border border-wikrama-gold/30">
                <label for="storage_location" class="block text-[11px] font-semibold text-wikrama-dark">
                    Lokasi Penyimpanan Barang Saat Ini (Khusus Temuan)
                </label>
                <input id="storage_location" name="storage_location" type="text" value="{{ old('storage_location') }}"
                       placeholder="Contoh: Diserahkan ke Ruang BK / Ruang Piket OSIS"
                       class="w-full px-3.5 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                <p class="text-[10px] text-wikrama-dark/80">Harap titipkan barang temuan ke petugas piket/BK agar keamanannya terjamin.</p>
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-[11px] font-semibold text-forest">Deskripsi Ciri Fisik Barang</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Tuliskan ciri umum seperti warna, stiker luar, atau kondisi fisik (jangan sebutkan ciri rahasia jika barang temuan)..."
                          class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">{{ old('description', $sourceReport?->description) }}</textarea>
            </div>
        </div>

        {{-- Kolom Kanan: Multi-Foto Upload (Tabel ReportPhotos) --}}
        <div class="lg:col-span-5 bg-white rounded-lg border border-warmborder p-7 space-y-5">
            <div class="space-y-1">
                <h2 class="text-base font-bold text-forest">Foto Barang (Multi-Foto)</h2>
                <p class="text-xs text-sage">Unggah hingga 5 foto dan tentukan 1 foto sebagai sampul utama (<code class="text-forest">is_primary</code>).</p>
            </div>

            <label for="photosInput"
                   class="block border border-dashed border-forest/30 bg-linen rounded-md p-6 text-center cursor-pointer hover:border-forest transition-colors">
                <span class="block text-xs font-semibold text-forest">+ Pilih Beberapa Foto Barang</span>
                <span class="block text-[11px] text-sage mt-1">Format JPG, PNG, WebP (Maks 3MB per foto)</span>
                <input id="photosInput" name="photos[]" type="file" accept="image/*" multiple class="hidden" onchange="renderPhotoPreviews(this)">
            </label>

            <input type="hidden" name="primary_photo_index" id="primaryPhotoIndex" value="0">

            <div id="photoPreviewList" class="space-y-2.5 text-xs">
                <p class="text-[11px] text-sage italic text-center py-2">Belum ada foto yang dipilih.</p>
            </div>

            <button type="submit" class="w-full py-3 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                Kirim Laporan Sekarang
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function setReportType(type) {
        document.getElementById('reportTypeInput').value = type;
        const btnLost = document.getElementById('btnTypeLost');
        const btnFound = document.getElementById('btnTypeFound');
        const storageBox = document.getElementById('storageLocationField');

        if (type === 'lost') {
            btnLost.className = "py-2.5 px-4 rounded-md text-xs font-semibold transition-colors cursor-pointer bg-forest text-white";
            btnFound.className = "py-2.5 px-4 rounded-md text-xs font-medium transition-colors cursor-pointer bg-white border border-warmborder text-sage hover:text-forest";
            storageBox.classList.add('hidden');
        } else {
            btnFound.className = "py-2.5 px-4 rounded-md text-xs font-semibold transition-colors cursor-pointer bg-forest text-white";
            btnLost.className = "py-2.5 px-4 rounded-md text-xs font-medium transition-colors cursor-pointer bg-white border border-warmborder text-sage hover:text-forest";
            storageBox.classList.remove('hidden');
        }
    }

    function selectPrimaryPhoto(idx) {
        document.getElementById('primaryPhotoIndex').value = idx;
        renderPhotoPreviews(document.getElementById('photosInput'));
    }

    function renderPhotoPreviews(input) {
        const list = document.getElementById('photoPreviewList');
        const primaryIdx = parseInt(document.getElementById('primaryPhotoIndex').value || '0', 10);

        if (!input.files || input.files.length === 0) {
            list.innerHTML = '<p class="text-[11px] text-sage italic text-center py-2">Belum ada foto yang dipilih.</p>';
            return;
        }

        list.innerHTML = '';
        Array.from(input.files).slice(0, 5).forEach((file, idx) => {
            const isPrim = idx === primaryIdx;
            const row = document.createElement('div');
            row.className = `flex items-center justify-between p-2.5 rounded-md border border-warmborder ${isPrim ? 'bg-wikrama-light' : 'bg-white'}`;

            const infoDiv = document.createElement('div');
            infoDiv.className = 'truncate pr-3';

            const nameP = document.createElement('p');
            nameP.className = 'font-semibold text-forest truncate';
            nameP.textContent = file.name; // Aman dari DOM-XSS

            const sizeP = document.createElement('p');
            sizeP.className = 'text-[10px] text-sage';
            sizeP.textContent = `${(file.size / 1024).toFixed(0)} KB`;

            infoDiv.appendChild(nameP);
            infoDiv.appendChild(sizeP);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `shrink-0 px-2.5 py-1 rounded text-[10px] font-semibold cursor-pointer ${isPrim ? 'bg-forest text-white' : 'bg-linen border border-warmborder text-sage hover:text-forest'}`;
            btn.textContent = isPrim ? '★ Foto Utama' : 'Jadikan Utama';
            btn.addEventListener('click', () => selectPrimaryPhoto(idx));

            row.appendChild(infoDiv);
            row.appendChild(btn);
            list.appendChild(row);
        });
    }

    // Initialize default state on load
    setReportType("{{ old('type', $defaultType) }}");
</script>
@endpush

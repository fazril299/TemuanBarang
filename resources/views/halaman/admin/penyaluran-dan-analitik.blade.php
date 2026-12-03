{{-- Halaman Admin: Penyaluran & Analitik (/admin/analitik-penyaluran) -> Admin\AnalyticsDisposalController@index --}}
@extends('layouts.utama')

@section('title', 'Analitik Hotspot & Penyaluran Barang — TemuBarang')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">OPERASIONAL / ANALITIK HOTSPOT &amp; PENYALURAN BARANG</p>
            <h1 class="text-2xl font-bold text-forest">Analitik Kehilangan &amp; Manajemen Barang Tak Bertuan</h1>
        </div>
        <button type="button" onclick="document.getElementById('disposalModal').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 self-start cursor-pointer">
            + Eksekusi Donasi / Pemusnahan
        </button>
    </div>

    {{-- Row 1: 2 Kartu Analitik Utama (Barang Sering Hilang & Ruangan Hotspot) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Kartu 1: Statistik Jenis Barang Paling Sering Hilang --}}
        <div class="bg-white rounded-lg border border-warmborder p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-forest">Statistik Jenis Barang Paling Sering Hilang</h2>
                <p class="text-xs text-sage">Agregasi jumlah laporan kehilangan berdasarkan jenis &amp; kategori barang</p>
            </div>

            <div class="space-y-4">
                @foreach ($topCategories as $cat)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-forest">{{ $loop->iteration }}. {{ $cat->name }}</span>
                            <span class="font-semibold text-terracotta">{{ $cat->lost_count }} Laporan ({{ $cat->lost_percentage }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-linen rounded-full overflow-hidden">
                            <div class="h-full bg-forest rounded-full" style="width: {{ max(5, $cat->lost_percentage) }}%"></div>
                        </div>
                        <p class="text-[10px] text-sage">{{ $cat->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kartu 2: Hotspot Ruangan Paling Sering Terjadi Kehilangan & Temuan --}}
        <div class="bg-white rounded-lg border border-warmborder p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-forest">Hotspot Ruangan / Area Paling Sering Terjadi Kehilangan</h2>
                <p class="text-xs text-sage">Titik rawan barang tertinggal dan lokasi penemuan terbanyak di sekolah</p>
            </div>

            <div class="space-y-2.5">
                @foreach ($hotspotRooms as $room)
                    <div class="p-3.5 rounded-md bg-linen border border-warmborder flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded bg-forest text-white text-xs font-bold flex items-center justify-center shrink-0">
                                {{ $loop->iteration }}
                            </span>
                            <div>
                                <p class="text-xs font-bold text-forest">{{ $room->name }}</p>
                                <p class="text-[11px] text-sage">
                                    {{ $room->description }} • Hilang: {{ $room->lost_count }} | Temuan: {{ $room->found_count }}
                                </p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-white border border-warmborder text-[11px] font-bold text-terracotta shrink-0">
                            {{ $room->total_cases }} Kasus
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Row 2: Tabel Manajemen Barang Tak Bertuan (Disposals) --}}
    <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
        <div class="px-6 py-4 border-b border-warmborder flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-forest">Daftar Barang Tak Bertuan yang Disalurkan / Didonasikan / Dibuang</h2>
                <p class="text-[11px] text-sage">Pencatatan transparan untuk barang temuan tanpa klaim (Tabel <code class="text-forest">disposals</code>)</p>
            </div>
            <span class="px-3 py-1 rounded bg-wikrama text-wikrama-dark text-[11px] font-bold self-start">
                {{ $disposalHistory->count() }} Barang Telah Diproses
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-linen text-sage border-b border-warmborder uppercase text-[10px] font-bold">
                    <tr>
                        <th class="py-3 px-5">Barang &amp; Jenis (Kategori)</th>
                        <th class="py-3 px-5">Status Aksi</th>
                        <th class="py-3 px-5">Tujuan / Penerima</th>
                        <th class="py-3 px-5">Tanggal &amp; Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-warmborder">
                    @forelse ($disposalHistory as $disp)
                        <tr class="hover:bg-linen/50 align-top">
                            <td class="py-4 px-5">
                                <p class="font-bold text-forest">{{ $disp->report->item_name }}</p>
                                <p class="text-[11px] text-sage">Jenis: {{ $disp->report->category?->name }}</p>
                            </td>
                            <td class="py-4 px-5">
                                @if ($disp->action_type === 'didonasikan')
                                    <span class="px-2.5 py-1 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold uppercase">
                                        DIDONASIKAN
                                    </span>
                                @elseif ($disp->action_type === 'disalurkan')
                                    <span class="px-2.5 py-1 rounded bg-[#EEF2FF] text-forest border border-warmborder text-[10px] font-bold uppercase">
                                        DISALURKAN
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded bg-[#FFF1F2] text-terracotta border border-[#FECDD3] text-[10px] font-bold uppercase">
                                        DIBUANG / DIMUSNAHKAN
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-semibold text-forest">{{ $disp->recipient_or_destination }}</p>
                            </td>
                            <td class="py-4 px-5 max-w-xs space-y-0.5">
                                <p class="font-semibold text-forest">{{ $disp->created_at->format('d M Y') }}</p>
                                <p class="text-[11px] text-sage">{{ $disp->notes ?: '-' }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 px-5 text-center text-sage">Belum ada catatan barang tak bertuan yang disalurkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- Modal Form Penyaluran / Donasi / Pemusnahan Barang Tak Bertuan --}}
<div id="disposalModal" class="hidden fixed inset-0 z-50 bg-forest/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-lg border border-warmborder max-w-lg w-full p-7 space-y-5">
        <div class="space-y-1">
            <p class="text-[10px] font-bold tracking-wider text-terracotta uppercase">MANAJEMEN BARANG TAK BERTUAN</p>
            <h3 class="text-lg font-bold text-forest">Catat Penyaluran / Donasi / Pemusnahan</h3>
        </div>

        <form action="{{ route('admin.disposals.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Pilih Barang Temuan Tanpa Klaim *</label>
                <select name="report_id" required class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="">-- Pilih Barang Temuan Aktif --</option>
                    @foreach ($eligibleReports as $rep)
                        <option value="{{ $rep->id }}">
                            {{ $rep->item_name }} ({{ $rep->category?->name }} — Ditemukan {{ $rep->report_date->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Jenis Tindakan *</label>
                <select name="action_type" required class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <option value="didonasikan">Didonasikan (Sosial/Panti)</option>
                    <option value="disalurkan">Disalurkan (Koperasi/UKS)</option>
                    <option value="dibuang">Dibuang / Dimusnahkan</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Tujuan / Lembaga Penerima *</label>
                <input type="text" name="recipient_or_destination" required placeholder="Contoh: Panti Asuhan Kasih Mandiri / Ruang UKS / Bank Sampah"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>

            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Catatan Berita Acara</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Tidak diklaim lebih dari 90 hari, disalurkan dalam kondisi bersih..."
                          class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('disposalModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-warmborder text-xs font-medium text-sage cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">
                    Simpan Penyaluran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

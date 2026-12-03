{{-- Halaman Admin: Klaim & Verifikasi (/admin/dashboard) -> Admin\DashboardController@index --}}
@extends('layouts.utama')

@section('title', 'Ruang Admin — TemuBarang SMK Wikrama')

@section('content')
<div class="space-y-8">

    {{-- Admin Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">OPERASIONAL / KLAIM &amp; VERIFIKASI</p>
            <h1 class="text-2xl font-bold text-forest">Pusat Kendali Admin Lost &amp; Found</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.analytics.index') }}"
               class="px-4 py-2 rounded-md bg-white border border-warmborder text-xs font-semibold text-forest hover:bg-white/70">
                Analitik &amp; Penyaluran Barang →
            </a>
        </div>
    </div>

    {{-- Summary Row --}}
    <div class="bg-white rounded-lg border border-warmborder grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-warmborder">
        <div class="p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-md bg-wikrama flex items-center justify-center text-lg font-bold text-wikrama-dark shrink-0">
                {{ $summary['pending_reports'] }}
            </div>
            <div>
                <p class="text-xs font-bold text-forest">Laporan Butuh Verifikasi</p>
                <p class="text-[11px] text-sage">Menunggu persetujuan tayang</p>
            </div>
        </div>
        <div class="p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-md bg-[#FFF1F2] flex items-center justify-center text-lg font-bold text-terracotta shrink-0">
                {{ $summary['pending_claims'] }}
            </div>
            <div>
                <p class="text-xs font-bold text-forest">Klaim Masuk Menunggu</p>
                <p class="text-[11px] text-sage">Bukti rahasia perlu dicocokkan</p>
            </div>
        </div>
        <div class="p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-md bg-forest flex items-center justify-center text-lg font-bold text-white shrink-0">
                {{ $summary['ready_handover'] }}
            </div>
            <div>
                <p class="text-xs font-bold text-forest">Siap Diserahterimakan</p>
                <p class="text-[11px] text-sage">Klaim disetujui, menunggu serah terima</p>
            </div>
        </div>
        <div class="p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-md bg-linen border border-warmborder flex items-center justify-center text-lg font-bold text-forest shrink-0">
                {{ $summary['unclaimed_found'] }}
            </div>
            <div>
                <p class="text-xs font-bold text-forest">Temuan Belum Diambil</p>
                <p class="text-[11px] text-sage">Bisa langsung di-ACC Admin BK</p>
            </div>
        </div>
    </div>

    {{-- Section 1: Antrean Verifikasi Laporan Baru (Pending Reports) --}}
    <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
        <div class="px-6 py-4 border-b border-warmborder flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-forest">Antrean Verifikasi Laporan Baru ({{ $pendingReports->count() }})</h2>
                <p class="text-[11px] text-sage">Periksa keabsahan data laporan sebelum diterbitkan ke papan sekolah.</p>
            </div>
        </div>

        @if ($pendingReports->isEmpty())
            <div class="p-6 text-xs text-sage">Seluruh laporan masuk telah diverifikasi.</div>
        @else
            <div class="divide-y divide-warmborder">
                @foreach ($pendingReports as $rep)
                    <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <x-badge-status :status="$rep->type" />
                                <span class="font-bold text-forest text-sm">{{ $rep->item_name }}</span>
                            </div>
                            <p class="text-sage">
                                Pelapor: <strong class="text-forest">{{ $rep->user->name }}</strong> •
                                {{ $rep->category?->name }} •
                                {{ $rep->room?->name ?? $rep->location }} ({{ $rep->report_date->format('d M Y') }})
                            </p>
                            @if ($rep->description)
                                <p class="text-forest/80 italic">"{{ $rep->description }}"</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form action="{{ route('admin.reports.verify', $rep) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="published">
                                <button type="submit" class="px-3.5 py-2 rounded-md bg-forest text-white font-semibold hover:opacity-90 cursor-pointer">
                                    Terbitkan (Publish)
                                </button>
                            </form>
                            <form action="{{ route('admin.reports.verify', $rep) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="px-3.5 py-2 rounded-md bg-white border border-warmborder text-terracotta font-semibold hover:bg-[#FFF1F2] cursor-pointer">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Section 2: Riwayat & Antrean Klaim Kepemilikan (Bukti Serah Terima Claims & Returns) --}}
    <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
        <div class="px-6 py-4 border-b border-warmborder flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-forest">Riwayat &amp; Antrean Klaim Kepemilikan (Bukti Serah Terima)</h2>
                <p class="text-[11px] text-sage">Menampilkan klaim aktif maupun riwayat barang yang sudah diambil sebagai bukti audit resmi.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-linen text-sage border-b border-warmborder uppercase text-[10px] font-bold">
                    <tr>
                        <th class="py-3 px-5">Barang Temuan</th>
                        <th class="py-3 px-5">Pengklaim / Penerima</th>
                        <th class="py-3 px-5">Bukti Ciri Rahasia &amp; Catatan</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-right">Aksi Admin / Bukti Ambil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-warmborder">
                    @forelse ($activeClaims as $claim)
                        <tr class="hover:bg-linen/50 align-top">
                            <td class="py-4 px-5">
                                <a href="{{ route('reports.show', $claim->report) }}" class="font-bold text-forest hover:text-terracotta">
                                    {{ $claim->report->item_name }}
                                </a>
                                <p class="text-[11px] text-sage">
                                    Kode Ambil: <strong class="text-forest">#CLM-{{ str_pad((string) $claim->id, 4, '0', STR_PAD_LEFT) }}</strong> •
                                    #REP-{{ $claim->report->id }} • {{ $claim->report->storage_location ?? 'Ruang Admin' }}
                                </p>
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-semibold text-forest">{{ $claim->user->name }}</p>
                                <p class="text-[11px] text-sage">
                                    NIS: {{ $claim->user->nis ?: '-' }} • {{ $claim->user->identity_label ?? $claim->user->email }}
                                </p>
                            </td>
                            <td class="py-4 px-5 max-w-sm space-y-1">
                                <p class="text-forest">"{{ $claim->ownership_description }}"</p>
                                @if ($claim->proof_description)
                                    <p class="text-[11px] text-sage">Bukti: {{ $claim->proof_description }}</p>
                                @endif
                                @if ($claim->proof_photo)
                                    <a href="{{ asset($claim->proof_photo) }}" target="_blank" class="inline-block text-[10px] font-bold text-terracotta hover:underline">
                                        Lihat Foto Bukti →
                                    </a>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                @if ($claim->itemReturn)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-forest text-white">
                                        SUDAH DIAMBIL
                                    </span>
                                @elseif ($claim->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-wikrama text-wikrama-dark border border-wikrama-gold/30">
                                        DISETUJUI • BELUM DIAMBIL
                                    </span>
                                @else
                                    <x-badge-status :status="$claim->status" />
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right space-y-2">
                                @if ($claim->itemReturn)
                                    <div class="text-[11px] text-sage space-y-0.5">
                                        <p class="font-semibold text-forest">{{ $claim->itemReturn->return_date->format('d M Y, H:i') }} WIB</p>
                                        <p>Admin BK: {{ $claim->itemReturn->returnedBy?->name ?? '-' }}</p>
                                        @if ($claim->itemReturn->notes)
                                            <p class="italic text-[10px]">"{{ $claim->itemReturn->notes }}"</p>
                                        @endif
                                    </div>
                                @elseif ($claim->status === 'pending')
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('admin.claims.review', $claim) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="decision" value="approved">
                                            <button type="submit" class="px-3 py-1.5 rounded bg-wikrama text-wikrama-dark font-bold text-[11px] hover:opacity-90 cursor-pointer">
                                                Setujui Klaim
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.claims.review', $claim) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="decision" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 rounded bg-white border border-warmborder text-terracotta font-semibold text-[11px] cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($claim->status === 'approved')
                                    <button type="button"
                                            onclick="openReturnModal(this)"
                                            data-claim-id="{{ $claim->id }}"
                                            data-item-name="{{ $claim->report->item_name }}"
                                            data-receiver-name="{{ $claim->user->name }}"
                                            class="px-3.5 py-2 rounded bg-forest text-white font-semibold text-[11px] hover:opacity-90 cursor-pointer">
                                        Tandai Sudah Diambil (Serah Terima)
                                    </button>
                                @else
                                    <span class="text-[11px] text-sage">Ditutup (Ditolak)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-5 text-center text-sage">Belum ada riwayat klaim atau serah terima barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Section 2B: Barang Temuan Aktif Belum Diambil (Bisa langsung di-ACC Admin BK) --}}
    <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
        <div class="px-6 py-4 border-b border-warmborder flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-forest">Barang Temuan Aktif / Belum Diambil ({{ $readyFoundReports->count() }})</h2>
                <p class="text-[11px] text-sage">Jika pemilik langsung datang ke Ruang BK tanpa klaim online dulu, Admin BK bisa langsung ACC sudah diambil menggunakan NIS pemilik.</p>
            </div>
        </div>

        <div class="divide-y divide-warmborder">
            @forelse ($readyFoundReports as $foundRep)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 text-xs">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold uppercase">BELUM DIAMBIL</span>
                            <a href="{{ route('reports.show', $foundRep) }}" class="font-bold text-forest text-sm hover:text-terracotta">
                                {{ $foundRep->item_name }}
                            </a>
                        </div>
                        <p class="text-sage">
                            #REP-{{ $foundRep->id }} •
                            {{ $foundRep->category?->name }} •
                            Disimpan di: <strong class="text-forest">{{ $foundRep->storage_location ?: 'Ruang Admin / BK' }}</strong> •
                            Penemu: {{ $foundRep->user->name }} (NIS: {{ $foundRep->user->nis ?: '-' }})
                        </p>
                        @if ($foundRep->linkedLostReport)
                            <p class="text-[11px] text-terracotta font-semibold">
                                Terhubung ke laporan kehilangan milik: {{ $foundRep->linkedLostReport->user->name }} (NIS: {{ $foundRep->linkedLostReport->user->nis ?: '-' }})
                            </p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        <button type="button"
                                onclick="openDirectReturnModal(this)"
                                data-report-id="{{ $foundRep->id }}"
                                data-item-name="{{ $foundRep->item_name }}"
                                data-expected-nis="{{ $foundRep->linkedLostReport?->user?->nis ?? '' }}"
                                class="px-4 py-2 rounded bg-forest text-white font-semibold text-[11px] hover:opacity-90 cursor-pointer">
                            Acc Sudah Diambil (Input NIS)
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-xs text-sage">
                    Tidak ada barang temuan aktif yang menunggu pengambilan langsung.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Section 3: Kelola Kategori & Riwayat Pengembalian Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Tambah Kategori --}}
        <div class="bg-white rounded-lg border border-warmborder p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-forest">Master Kategori Barang ({{ $categories->count() }})</h3>
                <a href="{{ route('admin.master.index') }}" class="text-[11px] font-semibold text-terracotta hover:underline">
                    Kelola Data Master (Edit/Hapus) →
                </a>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <span class="px-2.5 py-1 rounded bg-linen border border-warmborder text-[11px] font-medium text-forest">
                        {{ $cat->name }}
                    </span>
                @endforeach
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="pt-3 border-t border-warmborder flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori baru..."
                       class="flex-1 px-3 py-2 rounded-md border border-warmborder text-xs outline-none focus:border-forest">
                <button type="submit" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">
                    + Tambah
                </button>
            </form>
        </div>

        {{-- Riwayat Pengembalian Terbaru --}}
        <div class="bg-white rounded-lg border border-warmborder p-6 space-y-3">
            <h3 class="text-sm font-bold text-forest">Serah Terima Selesai Terbaru (Tabel Returns)</h3>
            <div class="space-y-2.5 text-xs">
                @forelse ($recentReturns as $ret)
                    <div class="p-3 rounded bg-linen border border-warmborder flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-forest">{{ $ret->claim->report->item_name }}</p>
                            <p class="text-[11px] text-sage">Penerima: {{ $ret->receivedBy->name }} • Penyerah: {{ $ret->returnedBy->name }}</p>
                        </div>
                        <span class="text-[10px] font-semibold text-sage shrink-0">{{ $ret->return_date->format('d M Y') }}</span>
                    </div>
                @empty
                    <p class="text-sage">Belum ada catatan pengembalian barang.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Modal Berita Acara Serah Terima Fisik (Tabel Returns) --}}
<div id="returnModal" class="hidden fixed inset-0 z-50 bg-forest/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-lg border border-warmborder max-w-lg w-full p-7 space-y-5">
        <div class="space-y-1">
            <p class="text-[10px] font-bold tracking-wider text-terracotta uppercase">BERITA ACARA PENGEMBALIAN BARANG</p>
            <h3 class="text-lg font-bold text-forest">Catat Serah Terima (Tabel Returns)</h3>
        </div>

        <div class="p-3.5 rounded-md bg-wikrama-light border border-wikrama-gold/30 text-xs space-y-0.5">
            <p class="font-bold text-wikrama-dark" id="modalItemName">-</p>
            <p class="text-[11px] text-wikrama-dark/80">Penerima Sah: <strong id="modalReceiverName">-</strong></p>
        </div>

        <form id="returnForm" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Tanggal &amp; Jam Serah Terima *</label>
                <input type="datetime-local" name="return_date" required value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Catatan Berita Acara</label>
                <textarea name="notes" rows="3" placeholder="Contoh: Barang diserahkan dalam kondisi lengkap dan baik..."
                          class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest"></textarea>
            </div>
            <p class="text-[11px] text-terracotta">
                ⚠️ Status laporan akan otomatis ditutup menjadi <strong>returned</strong> dan klaim lain otomatis ditolak.
            </p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('returnModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-warmborder text-xs font-medium text-sage cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">
                    Simpan Berita Acara
                </button>
            </div>
        </form>
    </div>
</div>
{{-- Modal Acc Pengambilan Langsung Barang Temuan (Berdasarkan NIS Pemilik) --}}
<div id="directReturnModal" class="hidden fixed inset-0 z-50 bg-forest/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-lg border border-warmborder max-w-lg w-full p-7 space-y-5">
        <div class="space-y-1">
            <p class="text-[10px] font-bold tracking-wider text-terracotta uppercase">KONFIRMASI PENGAMBILAN DI RUANG BK</p>
            <h3 class="text-lg font-bold text-forest">Acc Barang Sudah Diambil</h3>
        </div>

        <div class="p-3.5 rounded-md bg-wikrama-light border border-wikrama-gold/30 text-xs space-y-0.5">
            <p class="font-bold text-wikrama-dark" id="directModalItemName">-</p>
            <p class="text-[11px] text-wikrama-dark/80">Masukkan NIS siswa yang datang mengambil barang agar tercatat resmi di tabel <code class="font-bold">returns</code>.</p>
        </div>

        <form id="directReturnForm" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">NIS Siswa Pengambil *</label>
                <input id="directModalNis" type="text" name="receiver_nis" required placeholder="Contoh: 12510778"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Tanggal &amp; Jam Pengambilan *</label>
                <input type="datetime-local" name="return_date" required value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest">
            </div>
            <div class="space-y-1.5">
                <label class="block text-[11px] font-semibold text-forest">Catatan Penyerahan</label>
                <textarea name="notes" rows="2" placeholder="Contoh: Sudah dicek kartu pelajar / ciri barang, diserahkan langsung di Ruang BK."
                          class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest outline-none focus:border-forest"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('directReturnModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border border-warmborder text-xs font-medium text-sage cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-md bg-forest text-white text-xs font-semibold cursor-pointer">
                    Konfirmasi Sudah Diambil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openReturnModal(btn) {
        document.getElementById('modalItemName').textContent = btn.dataset.itemName || '';
        document.getElementById('modalReceiverName').textContent = btn.dataset.receiverName || '';
        document.getElementById('returnForm').action = `/admin/klaim/${btn.dataset.claimId}/serah-terima`;
        document.getElementById('returnModal').classList.remove('hidden');
    }

    function openDirectReturnModal(btn) {
        document.getElementById('directModalItemName').textContent = btn.dataset.itemName || '';
        document.getElementById('directModalNis').value = btn.dataset.expectedNis || '';
        document.getElementById('directReturnForm').action = `/admin/laporan/${btn.dataset.reportId}/serah-terima-langsung`;
        document.getElementById('directReturnModal').classList.remove('hidden');
    }
</script>
@endpush

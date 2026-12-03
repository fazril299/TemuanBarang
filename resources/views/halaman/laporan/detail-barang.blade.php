{{-- Halaman Detail Barang, Smart Matching & Klaim (/laporan/{id}) -> ReportController@show --}}
@extends('layouts.utama')

@section('title', $report->item_name . ' — TemuBarang')

@section('content')
<div class="space-y-6">

    {{-- Top Breadcrumb & Title --}}
    <div class="space-y-2">
        <a href="{{ route('home') }}" class="text-xs font-medium text-sage hover:text-forest">
            ← Kembali ke papan barang
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold text-sage">Detail Laporan #REP-{{ str_pad((string) $report->id, 4, '0', STR_PAD_LEFT) }}</p>
                <h1 class="text-2xl md:text-3xl font-bold text-forest">{{ $report->item_name }}</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-badge-status :status="$report->status" :type="$report->type" />
                @if ($report->status === 'returned')
                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-forest text-white">
                        SUDAH DIAMBIL
                    </span>
                @elseif ($report->type === 'found' && in_array($report->status, ['published', 'claimed'], true))
                    <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-[#FFF1F2] text-terracotta border border-[#FECDD3]">
                        BELUM DIAMBIL
                    </span>
                @endif
                @can('update', $report)
                    <a href="{{ route('reports.edit', $report) }}"
                       class="px-3 py-1 rounded border border-warmborder bg-white text-[11px] font-semibold text-forest hover:border-forest">
                        Edit
                    </a>
                @endcan
                @can('delete', $report)
                    <form action="{{ route('reports.destroy', $report) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1 rounded border border-[#FECDD3] bg-[#FFF1F2] text-[11px] font-semibold text-terracotta cursor-pointer">
                            Hapus
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    {{-- Main 2 Columns --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Kolom Kiri (Detail Barang & Audit Trail) --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-lg border border-warmborder overflow-hidden">

                {{-- Galeri Foto Utama --}}
                @php
                    $photos = $report->photos;
                    $mainPhoto = $report->primaryPhoto?->photo_path ?? $photos->first()?->photo_path;
                    $mainSrc = $mainPhoto ? (str_starts_with($mainPhoto, 'http') ? $mainPhoto : asset($mainPhoto)) : null;
                @endphp

                <div class="bg-linen border-b border-warmborder">
                    <div class="h-80 md:h-96 flex items-center justify-center overflow-hidden">
                        @if ($mainSrc)
                            <img id="mainPreviewImg" src="{{ $mainSrc }}" alt="{{ $report->item_name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-xs text-sage">Belum ada dokumentasi foto untuk laporan ini.</div>
                        @endif
                    </div>

                    @if ($photos->count() > 1)
                        <div class="p-3 bg-white border-t border-warmborder flex items-center gap-2.5 overflow-x-auto">
                            @foreach ($photos as $photo)
                                @php $thumbSrc = str_starts_with($photo->photo_path, 'http') ? $photo->photo_path : asset($photo->photo_path); @endphp
                                <button type="button" onclick="document.getElementById('mainPreviewImg').src='{{ $thumbSrc }}'"
                                        class="w-16 h-16 rounded-md overflow-hidden border border-warmborder hover:border-forest shrink-0 cursor-pointer">
                                    <img src="{{ $thumbSrc }}" alt="Thumb" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Metadata & Deskripsi --}}
                <div class="p-6 md:p-8 space-y-6">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-6 border-b border-warmborder text-xs">
                        <div>
                            <p class="text-[11px] text-sage">Kategori</p>
                            <p class="font-semibold text-forest mt-0.5">{{ $report->category?->name }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-sage">Lokasi Kejadian</p>
                            <p class="font-semibold text-forest mt-0.5">{{ $report->room?->name ?? $report->location }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-sage">Tanggal</p>
                            <p class="font-semibold text-forest mt-0.5">{{ $report->report_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-sage">{{ $report->type === 'found' ? 'Posisi Barang' : 'Pelapor' }}</p>
                            <p class="font-semibold text-forest mt-0.5">
                                {{ $report->type === 'found' ? ($report->storage_location ?: 'Ruang Admin') : $report->user->name }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-sm font-bold text-forest">Deskripsi Laporan</h2>
                        <p class="text-xs text-sage leading-relaxed">
                            {{ $report->description ?: 'Tidak ada catatan deskripsi tambahan.' }}
                        </p>
                    </div>

                    @if ($approvedClaim)
                        <div class="p-4 rounded-md bg-linen border border-warmborder flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1">
                                @if ($approvedClaim->itemReturn)
                                    <span class="inline-block px-2 py-0.5 rounded bg-forest text-white text-[10px] font-bold uppercase">
                                        SUDAH DIAMBIL / DIKEMBALIKAN
                                    </span>
                                    <p class="font-bold text-forest">
                                        Diambil oleh: {{ $approvedClaim->user->name }}
                                    </p>
                                    <p class="text-[11px] text-sage">
                                        Tanggal ambil: <strong class="text-forest">{{ $approvedClaim->itemReturn->return_date->format('d M Y, H:i') }} WIB</strong> •
                                        Diserahkan oleh: <strong class="text-forest">{{ $approvedClaim->itemReturn->returnedBy->name }}</strong>
                                    </p>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold uppercase">
                                        BELUM DIAMBIL — MENUNGGU PENGAMBILAN
                                    </span>
                                    <p class="font-bold text-forest">
                                        Klaim disetujui untuk: {{ $approvedClaim->user->name }}
                                    </p>
                                    <p class="text-[11px] text-sage">
                                        Lokasi pengambilan: <strong class="text-forest">{{ $report->storage_location ?: 'Ruang Admin / BK' }}</strong> (konfirmasi dicatat oleh Admin BK)
                                    </p>
                                @endif
                            </div>
                            <span class="px-2.5 py-1 rounded bg-white border border-warmborder text-[11px] font-bold text-forest self-start sm:self-center shrink-0">
                                NIS: {{ $approvedClaim->user->nis ?: '-' }}
                            </span>
                        </div>
                    @endif

                    {{-- Audit Trail (ReportHistories) --}}
                    <div class="pt-4 border-t border-warmborder space-y-3">
                        <h3 class="text-xs font-bold text-forest uppercase tracking-wider">Riwayat Status Laporan (Audit Trail)</h3>
                        <div class="space-y-3">
                            @forelse ($report->histories as $history)
                                <div class="flex items-start gap-3 text-xs">
                                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $loop->first ? 'bg-terracotta' : 'bg-warmborder' }}"></span>
                                    <div class="space-y-0.5">
                                        <p class="font-semibold text-forest">
                                            {{ strtoupper($history->new_status) }}
                                            <span class="font-normal text-sage">• {{ $history->created_at->format('d M Y H:i') }} WIB</span>
                                        </p>
                                        <p class="text-sage text-[11px]">{{ $history->note }} (oleh {{ $history->changedBy?->name }})</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-sage">Belum ada riwayat perubahan status.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Smart Matching Recommendations --}}
            @if ($smartMatches->isNotEmpty())
                <div class="bg-white rounded-lg border border-warmborder p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-terracotta uppercase">★ REKOMENDASI SMART MATCH</p>
                            <h3 class="text-sm font-bold text-forest">
                                Kandidat {{ $report->type === 'lost' ? 'Barang Temuan' : 'Laporan Kehilangan' }} yang Mirip
                            </h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($smartMatches as $match)
                            <a href="{{ route('reports.show', $match) }}"
                               class="p-3.5 rounded-md bg-linen border border-warmborder hover:border-forest transition-colors space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold">
                                        Cocok {{ $match->match_score }}%
                                    </span>
                                    <span class="text-[10px] text-sage">{{ $match->report_date->format('d M') }}</span>
                                </div>
                                <p class="text-xs font-bold text-forest line-clamp-1">{{ $match->item_name }}</p>
                                <p class="text-[11px] text-sage line-clamp-1">{{ $match->room?->name ?? $match->location }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan (Panel Klaim Kepemilikan) --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-lg border border-warmborder p-6 space-y-5 sticky top-24">
                @if ($report->type === 'found')
                    <div class="space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold">
                            VERIFIKASI KEPEMILIKAN
                        </span>
                        <h2 class="text-lg font-bold text-forest">Ini barang milikmu?</h2>
                        <p class="text-xs text-sage leading-relaxed">
                            Sebutkan ciri khusus rahasia yang tidak tampak pada foto publik untuk membuktikan bahwa ini milik Anda.
                        </p>
                    </div>

                    @if ($myClaim)
                        <div class="p-4 rounded-md bg-linen border border-warmborder space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-forest">Status Klaim Anda:</span>
                                <x-badge-status :status="$myClaim->status" />
                            </div>
                            <p class="text-sage text-[11px]">Ciri yang dikirim: "{{ $myClaim->ownership_description }}"</p>
                            <a href="{{ route('my.activities') }}" class="inline-block font-semibold text-terracotta hover:underline pt-1">
                                Pantau riwayat audit klaim →
                            </a>
                        </div>
                    @elseif ($approvedClaim)
                        <div class="p-4 rounded-md bg-linen border border-warmborder space-y-2 text-xs">
                            @if ($approvedClaim->itemReturn)
                                <span class="inline-block px-2 py-0.5 rounded bg-forest text-white text-[10px] font-bold uppercase">
                                    SUDAH DIAMBIL
                                </span>
                                <p class="text-forest font-semibold">
                                    Barang ini sudah diambil oleh <span class="font-bold">{{ $approvedClaim->user->name }}</span>
                                    (NIS: <span class="font-bold">{{ $approvedClaim->user->nis ?: '-' }}</span>)
                                    pada <span class="font-bold">{{ $approvedClaim->itemReturn->return_date->format('d M Y, H:i') }} WIB</span>.
                                </p>
                                <p class="text-[11px] text-sage">
                                    Diserahkan oleh Admin BK: {{ $approvedClaim->itemReturn->returnedBy->name }}
                                </p>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold uppercase">
                                    BELUM DIAMBIL
                                </span>
                                <p class="text-forest font-semibold">
                                    Klaim disetujui untuk <span class="font-bold">{{ $approvedClaim->user->name }}</span>
                                    (NIS: <span class="font-bold">{{ $approvedClaim->user->nis ?: '-' }}</span>), menunggu pengambilan di
                                    <span class="font-bold">{{ $report->storage_location ?: 'Ruang Admin / BK' }}</span>.
                                </p>
                            @endif
                        </div>
                    @elseif (in_array($report->status, ['published', 'claimed'], true))
                        @auth
                            @if (auth()->id() === $report->user_id)
                                <div class="p-4 rounded-md bg-linen border border-warmborder text-xs text-sage">
                                    Anda adalah pelapor penemuan barang ini sehingga tidak dapat mengajukan klaim atas temuan sendiri.
                                </div>
                            @elseif ($report->linkedLostReport && auth()->id() !== $report->linkedLostReport->user_id)
                                <div class="p-4 rounded-md bg-linen border border-warmborder space-y-2 text-xs">
                                    <span class="inline-block px-2 py-0.5 rounded bg-forest text-white text-[10px] font-bold uppercase">
                                        TERKUNCI UNTUK PEMILIK ASAL
                                    </span>
                                    <p class="text-sage leading-relaxed">
                                        Barang temuan ini terhubung dengan laporan kehilangan milik pemilik asal dan tidak dapat diklaim oleh pengguna lain.
                                    </p>
                                </div>
                            @else
                                @if ($report->linkedLostReport)
                                    <div class="p-3.5 rounded-md bg-wikrama-light border border-wikrama-gold/30 text-[11px] text-wikrama-dark leading-relaxed">
                                        Barang ini dilaporkan ditemukan oleh <strong>{{ $report->user->name }}</strong>
                                        (NIS: <strong>{{ $report->user->nis ?: '-' }}</strong>) berdasarkan laporan kehilangan Anda.
                                        @if ($report->storage_location)
                                            <br>Diserahkan ke: <strong>{{ $report->storage_location }}</strong>.
                                        @endif
                                    </div>
                                @endif

                                <form action="{{ route('claims.store', $report) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div class="space-y-1.5">
                                    <label for="ownership_description" class="block text-[11px] font-semibold text-forest">
                                        Ciri Khusus Rahasia *
                                    </label>
                                    <textarea id="ownership_description" name="ownership_description" rows="4" required
                                              placeholder="Contoh: Ada inisial nama tergores di balik tali, wallpaper HP, atau stiker di bagian dalam..."
                                              class="w-full px-3 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-linen outline-none focus:border-forest">{{ old('ownership_description') }}</textarea>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="proof_description" class="block text-[11px] font-semibold text-forest">
                                        Keterangan Bukti Pendukung
                                    </label>
                                    <input id="proof_description" name="proof_description" type="text" value="{{ old('proof_description') }}"
                                           placeholder="Contoh: Nota pembelian / kotak kemasan / foto lama"
                                           class="w-full px-3 py-2 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                                </div>

                                <div class="space-y-1.5">
                                    <label for="proof_photo" class="block text-[11px] font-semibold text-forest">
                                        Upload Foto Bukti (Privat Admin)
                                    </label>
                                    <input id="proof_photo" name="proof_photo" type="file" accept="image/*"
                                           class="w-full text-[11px] text-sage file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-warmborder file:text-xs file:font-semibold file:bg-linen file:text-forest">
                                </div>

                                <p class="text-[10px] text-sage leading-normal">
                                    Data bukti klaim bersifat rahasia dan hanya dapat diperiksa oleh Admin BK/Lost &amp; Found.
                                </p>

                                <button type="submit" class="w-full py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                                    Kirim Bukti Klaim
                                </button>
                            </form>
                            @endif
                        @else
                            <div class="p-4 rounded-md bg-linen border border-warmborder space-y-3 text-center">
                                <p class="text-xs text-sage">Silakan masuk dengan akun sekolah Anda untuk mengajukan klaim kepemilikan.</p>
                                <a href="{{ route('login') }}" class="block w-full py-2.5 rounded-md bg-forest text-white text-xs font-semibold">
                                    Masuk untuk Klaim Barang
                                </a>
                            </div>
                        @endauth
                    @else
                        <div class="p-4 rounded-md bg-linen border border-warmborder text-xs text-sage">
                            Laporan ini telah ditutup (status: <strong class="text-forest uppercase">{{ $report->status }}</strong>).
                        </div>
                    @endif
                @else
                    @if ($linkedFoundReport)
                        @php
                            $linkedApprovedClaim = $linkedFoundReport->claims->first();
                            $isAlreadyPickedUp = $linkedFoundReport->status === 'returned' || (bool) $linkedApprovedClaim?->itemReturn;
                        @endphp
                        <div class="space-y-3">
                            <span class="inline-block px-2.5 py-0.5 rounded {{ $isAlreadyPickedUp ? 'bg-forest text-white' : 'bg-wikrama text-wikrama-dark' }} text-[10px] font-bold">
                                {{ $isAlreadyPickedUp ? 'SUDAH DIAMBIL PEMILIK' : 'BELUM DIAMBIL — BARANG DITEMUKAN' }}
                            </span>
                            <h2 class="text-lg font-bold text-forest">
                                {{ $isAlreadyPickedUp ? 'Barang sudah diambil oleh pemilik' : 'Sudah ada yang menemukan barang ini' }}
                            </h2>
                            <div class="p-4 rounded-md bg-linen border border-warmborder space-y-1.5 text-xs">
                                <p class="text-forest">
                                    Ditemukan oleh: <strong>{{ $linkedFoundReport->user->name }}</strong>
                                </p>
                                <p class="text-sage">
                                    NIS Penemu: <strong class="text-forest">{{ $linkedFoundReport->user->nis ?: '-' }}</strong>
                                </p>
                                <p class="text-sage">
                                    Diserahkan ke: <strong class="text-forest">{{ $linkedFoundReport->storage_location ?: 'Ruang Admin / BK' }}</strong>
                                </p>
                                @if ($isAlreadyPickedUp && $linkedApprovedClaim?->itemReturn)
                                    <p class="text-sage pt-1 border-t border-warmborder">
                                        Diambil pada: <strong class="text-forest">{{ $linkedApprovedClaim->itemReturn->return_date->format('d M Y, H:i') }} WIB</strong>
                                        (Admin BK: {{ $linkedApprovedClaim->itemReturn->returnedBy->name }})
                                    </p>
                                @endif
                            </div>
                            <a href="{{ route('reports.show', $linkedFoundReport) }}"
                               class="block text-center w-full py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90">
                                {{ $isAlreadyPickedUp ? 'Lihat Detail Laporan Temuan →' : 'Lihat Detail & Konfirmasi Klaim →' }}
                            </a>
                        </div>
                    @else
                        <div class="space-y-3">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-[#FFF1F2] text-terracotta border border-[#FECDD3] text-[10px] font-bold">
                                LAPORAN KEHILANGAN
                            </span>
                            <h2 class="text-lg font-bold text-forest">Menemukan barang ini?</h2>
                            <p class="text-xs text-sage leading-relaxed">
                                Jika Anda menemukan barang dengan ciri seperti di samping, silakan buat laporan temuan atau serahkan langsung ke Ruang Admin/BK.
                            </p>
                            <a href="{{ route('reports.create', ['type' => 'found', 'from_report' => $report->id]) }}"
                               class="block text-center w-full py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90">
                                + Laporkan Penemuan Barang
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

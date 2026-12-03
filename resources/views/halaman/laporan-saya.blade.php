{{-- Halaman Laporan Saya & Pelacakan Klaim (/aktivitas-saya) -> ClaimController@myActivities --}}
@extends('layouts.utama')

@section('title', 'Aktivitas Saya — TemuBarang')

@section('content')
<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">PORTAL PENGGUNA • AKTIVITAS SAYA</p>
            <h1 class="text-2xl font-bold text-forest">Laporan &amp; Pelacakan Klaim Saya</h1>
        </div>
        <a href="{{ route('reports.create') }}" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold self-start">
            + Buat Laporan Baru
        </a>
    </div>

    {{-- Section 1: Pelacakan Klaim Kepemilikan (Claims & ClaimHistories) --}}
    <section class="bg-white rounded-lg border border-warmborder p-6 md:p-8 space-y-6">
        <div class="border-b border-warmborder pb-4">
            <h2 class="text-base font-bold text-forest">Status Pengajuan Klaim &amp; Riwayat Audit</h2>
            <p class="text-xs text-sage">Pantau proses verifikasi bukti kepemilikan Anda secara transparan.</p>
        </div>

        @forelse ($myClaims as $claim)
            <div class="p-5 rounded-md bg-linen border border-warmborder space-y-5">
                {{-- Header Item Klaim --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('reports.show', $claim->report) }}" class="text-sm font-bold text-forest hover:text-terracotta">
                            {{ $claim->report->item_name }}
                        </a>
                        <p class="text-[11px] text-sage">
                            Kode Ambil: <strong class="text-forest">#CLM-{{ str_pad((string) $claim->id, 4, '0', STR_PAD_LEFT) }}</strong> •
                            Diajukan {{ $claim->created_at->format('d M Y, H:i') }} WIB • Kategori: {{ $claim->report->category?->name }}
                        </p>
                    </div>
                    <x-badge-status :status="$claim->itemReturn ? 'returned' : $claim->status" />
                </div>

                @if ($claim->itemReturn)
                    <div class="p-3.5 rounded-md bg-white border border-forest/30 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded bg-forest text-white text-[10px] font-bold uppercase mb-1">SUDAH DIAMBIL</span>
                            <p class="text-forest font-semibold">
                                Barang sudah Anda ambil pada <strong>{{ $claim->itemReturn->return_date->format('d M Y, H:i') }} WIB</strong>.
                            </p>
                        </div>
                        <span class="text-[11px] text-sage">Dicatat Admin BK: <strong class="text-forest">{{ $claim->itemReturn->returnedBy?->name }}</strong></span>
                    </div>
                @elseif ($claim->status === 'approved')
                    <div class="p-3.5 rounded-md bg-wikrama-light border border-wikrama-gold/40 space-y-1 text-xs">
                        <span class="inline-block px-2 py-0.5 rounded bg-wikrama text-wikrama-dark text-[10px] font-bold uppercase">BELUM DIAMBIL</span>
                        <p class="text-wikrama-dark font-semibold">
                            Klaim disetujui! Silakan ambil barang di <strong>{{ $claim->report->storage_location ?: 'Ruang Admin / BK' }}</strong>
                            dengan menunjukkan <strong>NIS ({{ auth()->user()->nis ?: '-' }})</strong> &amp; Kode Ambil
                            <strong>#CLM-{{ str_pad((string) $claim->id, 4, '0', STR_PAD_LEFT) }}</strong> kepada Admin BK.
                        </p>
                    </div>
                @endif

                {{-- Progress Stepper 4 Langkah --}}
                @php
                    $step2 = in_array($claim->status, ['approved', 'rejected']) || $claim->histories->count() > 1;
                    $step3 = $claim->status === 'approved';
                    $step4 = (bool) $claim->itemReturn;
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 rounded-md bg-white border border-warmborder text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-forest text-white text-[10px] font-bold flex items-center justify-center">1</span>
                        <span class="font-semibold text-forest">Diajukan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full {{ $step2 ? 'bg-forest text-white' : 'bg-warmborder text-sage' }} text-[10px] font-bold flex items-center justify-center">2</span>
                        <span class="{{ $step2 ? 'font-semibold text-forest' : 'text-sage' }}">Diperiksa Admin</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full {{ $step3 ? 'bg-wikrama-gold text-white' : 'bg-warmborder text-sage' }} text-[10px] font-bold flex items-center justify-center">3</span>
                        <span class="{{ $step3 ? 'font-semibold text-forest' : 'text-sage' }}">Disetujui</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full {{ $step4 ? 'bg-forest text-white' : 'bg-warmborder text-sage' }} text-[10px] font-bold flex items-center justify-center">4</span>
                        <span class="{{ $step4 ? 'font-semibold text-forest' : 'text-sage' }}">Serah Terima</span>
                    </div>
                </div>

                {{-- Detail Bukti & Audit Log --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-md bg-white border border-warmborder space-y-2">
                        <p class="font-bold text-forest">Ciri Khusus yang Anda Kirim:</p>
                        <p class="text-sage">"{{ $claim->ownership_description }}"</p>
                        @if ($claim->proof_description)
                            <p class="text-[11px] text-sage pt-1">Bukti tambahan: {{ $claim->proof_description }}</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-md bg-white border border-warmborder space-y-2.5">
                        <p class="font-bold text-forest">Riwayat Audit (ClaimHistories):</p>
                        @foreach ($claim->histories as $hist)
                            <div class="border-l-2 border-terracotta pl-3 space-y-0.5 text-[11px]">
                                <p class="font-semibold text-terracotta">
                                    {{ $hist->old_status ? "{$hist->old_status} → {$hist->new_status}" : $hist->new_status }}
                                    <span class="font-normal text-sage">({{ $hist->created_at->format('d M H:i') }})</span>
                                </p>
                                <p class="text-forest">{{ $hist->note }}</p>
                                <p class="text-sage text-[10px]">Oleh: {{ $hist->changedBy?->name }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <p class="text-xs text-sage py-4">Anda belum memiliki pengajuan klaim barang.</p>
        @endforelse
    </section>

    {{-- Section 2: Laporan Barang yang Saya Buat --}}
    <section class="space-y-4">
        <div>
            <h2 class="text-base font-bold text-forest">Riwayat Laporan yang Saya Buat ({{ $myReports->count() }})</h2>
            <p class="text-xs text-sage">Mencakup laporan yang masih berstatus pending maupun sudah terbit.</p>
        </div>

        @if ($myReports->isEmpty())
            <div class="bg-white rounded-lg border border-warmborder p-8 text-center text-xs text-sage">
                Anda belum membuat laporan kehilangan atau penemuan barang.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($myReports as $report)
                    <x-kartu-barang :report="$report" />
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection

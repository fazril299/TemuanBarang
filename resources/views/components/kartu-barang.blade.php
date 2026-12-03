{{-- Komponen Kartu Barang: dipakai di Beranda, Barang Hilang/Temuan, dan Laporan Saya --}}
@props(['report'])

@php
    $coverPhoto = $report->primaryPhoto?->photo_path
        ?? $report->photos->first()?->photo_path
        ?? null;

    if ($coverPhoto && ! str_starts_with($coverPhoto, 'http')) {
        $coverPhoto = asset($coverPhoto);
    }
@endphp

<a href="{{ route('reports.show', $report) }}"
   class="group bg-white rounded-lg border border-warmborder overflow-hidden flex flex-col hover:border-forest/40 transition-colors">

    {{-- Media Preview --}}
    <div class="relative h-48 bg-linen overflow-hidden border-b border-warmborder">
        @if ($coverPhoto)
            <img src="{{ $coverPhoto }}" alt="{{ $report->item_name }}"
                 class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300" loading="lazy">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-sage text-xs">
                <svg class="w-8 h-8 mb-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>Tanpa Foto</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5 pr-3">
            <x-badge-status :status="$report->status" :type="$report->type" />
            @if ($report->status === 'returned')
                <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-forest text-white">
                    SUDAH DIAMBIL
                </span>
            @elseif ($report->type === 'found' && in_array($report->status, ['published', 'claimed'], true))
                <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase bg-white/95 text-terracotta border border-[#FECDD3]">
                    BELUM DIAMBIL
                </span>
            @endif
        </div>

        @if ($report->type === 'found' && $report->storage_location)
            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded bg-white/95 border border-warmborder text-[10px] font-semibold text-forest">
                {{ $report->storage_location }}
            </span>
        @endif
    </div>

    {{-- Body Content --}}
    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
        <div class="space-y-1.5">
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">
                {{ $report->category?->name ?? 'Umum' }}
            </p>
            <h3 class="font-bold text-[15px] text-forest group-hover:text-terracotta transition-colors line-clamp-1">
                {{ $report->item_name }}
            </h3>
            <p class="text-xs text-sage line-clamp-2 leading-relaxed">
                {{ $report->description ?: 'Tidak ada deskripsi tambahan.' }}
            </p>
        </div>

        <div class="pt-3 border-t border-warmborder/70 flex items-center justify-between text-[11px] text-sage">
            <span class="truncate pr-2">
                {{ $report->room?->name ?? $report->location }}
            </span>
            <span class="shrink-0 font-semibold text-terracotta flex items-center gap-1">
                Lihat detail →
            </span>
        </div>
    </div>
</a>

{{-- Komponen Badge Status: menampilkan label status BELUM DIAMBIL / SUDAH DIAMBIL / PENDING / dll --}}
@props(['status', 'type' => null])

@php
    $label = match ($status) {
        'found' => 'DITEMUKAN',
        'lost' => 'KEHILANGAN',
        'pending' => 'MENUNGGU VERIFIKASI',
        'published' => $type === 'found' ? 'DITEMUKAN' : ($type === 'lost' ? 'KEHILANGAN' : 'DIPUBLIKASIKAN'),
        'claimed' => 'PROSES KLAIM',
        'approved' => 'DISETUJUI',
        'returned' => 'DIKEMBALIKAN',
        'donated' => 'DIDONASIKAN / DISALURKAN',
        'disposed' => 'DIMUSNAHKAN',
        'rejected' => 'DITOLAK',
        default => strtoupper((string) $status),
    };

    $classes = match ($status) {
        'found', 'approved', 'donated' => 'bg-wikrama text-wikrama-dark border border-wikrama-gold/30',
        'published' => $type === 'found'
            ? 'bg-wikrama text-wikrama-dark border border-wikrama-gold/30'
            : 'bg-[#FFF1F2] text-terracotta border border-[#FECDD3]',
        'lost', 'rejected', 'disposed' => 'bg-[#FFF1F2] text-terracotta border border-[#FECDD3]',
        'claimed' => 'bg-forest text-white border border-forest',
        'returned' => 'bg-linen text-forest border border-warmborder',
        default => 'bg-linen text-sage border border-warmborder',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-wide uppercase {$classes}"]) }}>
    {{ $label }}
</span>

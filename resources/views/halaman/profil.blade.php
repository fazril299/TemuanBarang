{{-- Halaman Profil Akun (/profil) -> ProfileController@show (klik avatar di navbar) --}}
@extends('layouts.utama')

@section('title', 'Profil Akun — TemuBarang')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">PORTAL PENGGUNA • PROFIL AKUN</p>
            <h1 class="text-2xl font-bold text-forest">Profil &amp; Keamanan Akun Sekolah</h1>
            <p class="text-xs text-sage">Kelola nama tampilan, kontak aktif, dan kata sandi akun Anda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start">
            <a href="{{ route('my.activities') }}" class="px-4 py-2 rounded-md bg-white border border-warmborder text-xs font-semibold text-forest hover:bg-white/70 transition-colors">
                Aktivitas &amp; Laporan Saya
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity">
                    Ruang Admin →
                </a>
            @endif
        </div>
    </div>

    {{-- Kartu Identitas & Ringkasan Aktivitas --}}
    <section class="bg-white rounded-lg border border-warmborder overflow-hidden">
        <div class="p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-warmborder">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-forest text-white text-xl font-bold flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-bold text-forest">{{ $user->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-wikrama text-wikrama-dark' : 'bg-linen border border-warmborder text-forest' }}">
                            {{ $user->isAdmin() ? 'Admin Lost & Found' : 'Warga Sekolah' }}
                        </span>
                    </div>
                    <p class="text-xs text-sage">
                        {{ $user->identity_label ?: ($user->nis ? 'NIS ' . $user->nis : ucfirst($user->role)) }}
                    </p>
                    <p class="text-[11px] text-sage">
                        Email terdaftar: <span class="font-medium text-forest">{{ $user->email }}</span>
                        @if ($user->phone)
                            • Kontak: <span class="font-medium text-forest">{{ $user->phone }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="px-4 py-3 rounded-md bg-linen border border-warmborder text-xs space-y-0.5 shrink-0">
                <p class="text-[10px] font-bold tracking-wider text-sage uppercase">NIS Terdaftar</p>
                <p class="text-base font-bold text-forest">{{ $user->nis ?: '-' }}</p>
                <p class="text-[11px] text-sage">Dikelola oleh Kesiswaan SMK Wikrama</p>
            </div>
        </div>

        {{-- 4-Column Stat Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-warmborder">
            <div class="p-5 space-y-1">
                <p class="text-[11px] font-medium text-sage">Total Laporan Saya</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-forest">{{ $summary['total_reports'] }}</span>
                    <span class="text-[11px] text-sage">{{ $summary['active_reports'] }} aktif</span>
                </div>
            </div>
            <div class="p-5 space-y-1">
                <p class="text-[11px] font-medium text-sage">Pengajuan Klaim</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-forest">{{ $summary['total_claims'] }}</span>
                    <span class="text-[11px] text-sage">{{ $summary['approved_claims'] }} disetujui</span>
                </div>
            </div>
            <div class="p-5 space-y-1">
                <p class="text-[11px] font-medium text-sage">Barang Diterima</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-wikrama-gold">{{ $summary['received_returns'] }}</span>
                    <span class="text-[11px] text-sage">Serah terima selesai</span>
                </div>
            </div>
            <div class="p-5 space-y-1">
                @if ($user->isAdmin())
                    <p class="text-[11px] font-medium text-sage">Antrean Verifikasi Admin</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-bold text-terracotta">{{ $summary['pending_admin_queue'] }}</span>
                        <span class="text-[11px] text-sage">Laporan menunggu ACC</span>
                    </div>
                @else
                    <p class="text-[11px] font-medium text-sage">Bergabung Sejak</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-base font-bold text-forest">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Form Edit Profil & Ubah Kata Sandi --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

        {{-- Form Informasi Profil --}}
        <section class="bg-white rounded-lg border border-warmborder p-6 space-y-5">
            <div class="border-b border-warmborder pb-4">
                <h2 class="text-base font-bold text-forest">Informasi Akun &amp; Kontak</h2>
                <p class="text-xs text-sage">NIS, email, dan peran akun dikunci oleh Kesiswaan agar identitas pelapor tetap valid.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-forest mb-1.5">NIS (Nomor Induk Siswa)</label>
                    <input type="text" value="{{ $user->nis ?: '-' }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-linen text-xs text-sage cursor-not-allowed">
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-forest mb-1.5">Nama Lengkap / Tampilan</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120"
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-forest mb-1.5">Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="25" placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                    <p class="text-[11px] text-sage mt-1">Membantu petugas BK menghubungi Anda saat barang siap diambil.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-forest mb-1.5">Email Terdaftar</label>
                    <input type="text" value="{{ $user->email }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-linen text-xs text-sage cursor-not-allowed">
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </form>
        </section>

        {{-- Form Ubah Kata Sandi --}}
        <section class="bg-white rounded-lg border border-warmborder p-6 space-y-5">
            <div class="border-b border-warmborder pb-4">
                <h2 class="text-base font-bold text-forest">Ubah Kata Sandi</h2>
                <p class="text-xs text-sage">Gunakan kata sandi minimal 6 karakter yang mudah Anda ingat dan aman.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-forest mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" required
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-forest mb-1.5">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-forest mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-md border border-warmborder bg-white text-xs text-forest outline-none focus:border-forest">
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-md bg-white border border-warmborder text-forest text-xs font-semibold hover:bg-linen transition-colors cursor-pointer">
                    Perbarui Kata Sandi
                </button>
            </form>
        </section>
    </div>

    {{-- Laporan Terbaru Milik Pengguna --}}
    <section class="bg-white rounded-lg border border-warmborder p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-warmborder pb-4">
            <div>
                <h2 class="text-base font-bold text-forest">Laporan Terbaru Anda</h2>
                <p class="text-xs text-sage">Ringkasan 4 laporan terakhir yang Anda buat.</p>
            </div>
            <a href="{{ route('my.activities') }}" class="text-xs font-semibold text-terracotta hover:underline">
                Lihat semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($recentReports as $report)
                <a href="{{ route('reports.show', $report) }}" class="p-4 rounded-md bg-linen border border-warmborder flex items-center justify-between gap-4 hover:border-forest transition-colors">
                    <div class="min-w-0 space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold uppercase {{ $report->type === 'found' ? 'text-wikrama-dark' : 'text-terracotta' }}">
                                {{ $report->type === 'found' ? 'Ditemukan' : 'Kehilangan' }}
                            </span>
                            <span class="text-[11px] text-sage">• {{ $report->report_date->format('d M Y') }}</span>
                        </div>
                        <p class="text-xs font-bold text-forest truncate">{{ $report->item_name }}</p>
                        <p class="text-[11px] text-sage truncate">{{ $report->room?->name ?? $report->location }}</p>
                    </div>
                    <x-badge-status :status="$report->status" />
                </a>
            @empty
                <div class="md:col-span-2 py-8 text-center text-xs text-sage">
                    Anda belum membuat laporan barang hilang atau temuan.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection

{{-- Halaman Masuk (/login) -> AuthController@showLogin --}}
@extends('layouts.utama')

@section('title', 'Masuk — TemuBarang SMK Wikrama')

@section('content')
<div class="max-w-md mx-auto py-8">
    <div class="bg-white rounded-lg border border-warmborder p-8 space-y-6">

        <div class="space-y-1">
            <p class="text-[10px] font-bold tracking-wider text-sage uppercase">AUTENTIKASI AKUN</p>
            <h1 class="text-xl font-bold text-forest">Masuk ke TemuBarang</h1>
            <p class="text-xs text-sage">Masukkan NIS Anda dan kata sandi (tanpa perlu mengetik <code class="text-forest">@gmail.com</code>).</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="nis" class="block text-[11px] font-semibold text-forest">Nomor Induk Siswa (NIS)</label>
                <input id="nis" name="nis" type="text" inputmode="numeric" value="{{ old('nis') }}" required autofocus
                       placeholder="contoh: 12510778"
                       class="w-full px-3.5 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-[11px] font-semibold text-forest">Kata Sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="text" required
                           placeholder="Masukkan NIS Anda"
                           class="w-full pl-3.5 pr-11 py-2.5 rounded-md border border-warmborder text-xs text-forest bg-white outline-none focus:border-forest">
                    <button type="button" onclick="togglePasswordVisibility('password', this)"
                            title="Sembunyikan / Tampilkan sandi"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-sage hover:text-forest cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-sage cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-warmborder text-forest">
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit" class="w-full py-2.5 rounded-md bg-forest text-white text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        <div class="p-4 rounded-md bg-linen border border-warmborder space-y-1 text-[11px] text-sage leading-relaxed">
            <p class="font-semibold text-forest">Belum memiliki akun atau mengalami kendala masuk?</p>
            <p>Pembuatan akun baru dan pemulihan kata sandi hanya dilakukan melalui pihak <strong class="text-terracotta">Kesiswaan SMK Wikrama Kota Bogor</strong>.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        btn.classList.toggle('text-terracotta', isVisible);
    }
</script>
@endpush

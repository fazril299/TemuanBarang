<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TemuBarang — SMK Wikrama Kota Bogor')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-linen text-forest min-h-screen flex flex-col">

    <x-navbar />

    {{-- Flash Notifications --}}
    {{-- session itu buat --}}
    @if (session('success') || $errors->any()) 
        <div class="max-w-7xl w-full mx-auto px-6 md:px-12 pt-5">
            @if (session('success'))
                <div class="bg-wikrama border border-wikrama-gold/30 text-wikrama-dark px-4 py-3 rounded-lg text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-wikrama-dark/70 hover:text-wikrama-dark font-bold ml-4">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-[#FFF1F2] border border-[#FECDD3] text-terracotta px-4 py-3 rounded-lg text-xs font-medium mt-2">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 md:px-12 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-warmborder bg-white py-5 mt-12">
        <div class="max-w-7xl mx-auto px-6 md:px-12 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-sage">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama" class="w-6 h-6 rounded-full object-cover">
                <span><strong class="text-forest">temu</strong>barang — Sistem Informasi Kehilangan &amp; Temuan SMK Wikrama Kota Bogor</span>
            </div>
            <span>Terintegrasi 11 Tabel Database &amp; Audit Trail Transparan</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

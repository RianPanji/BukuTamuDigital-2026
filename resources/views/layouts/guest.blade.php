<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $appSetting->app_name ?? config('app.name', 'Buku Tamu Digital') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Animasi ringan, tanpa library */
        .fade-up {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp .55s ease-out forwards;
        }
        .fade-up.delay-1 { animation-delay: .05s; }
        .fade-up.delay-2 { animation-delay: .12s; }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-900">

    {{-- HEADER HERO (BG BIRU TIDAK MENYENTUH FORM) --}}
    <header class="relative overflow-hidden">
        <div class="bg-gradient-to-r from-[#0b4aa6] via-[#0b63b9] to-[#0f7a86]">
            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">

                {{-- bubble background --}}
                <div class="absolute w-72 h-72 bg-white/20 rounded-full -left-32 top-10"></div>
                <div class="absolute w-80 h-80 bg-white/20 rounded-full -right-40 -top-24"></div>

                {{-- LOGO (DINAMIS DARI SETTING) --}}
                <div class="flex justify-center fade-up">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/20
                                flex items-center justify-center overflow-hidden shadow">
                        @if(!empty($appSetting?->logo_path))
                            <img
                                src="{{ asset('storage/' . $appSetting->logo_path) }}"
                                alt="Logo"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="text-white font-extrabold text-lg">
                                {{ strtoupper(substr($appSetting->app_name ?? 'BTD', 0, 1)) }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Judul (TANPA CHIP FORM PENDAFTARAN TAMU) --}}
                <div class="text-center mt-5 fade-up delay-1">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        {{ $appSetting->app_name ?? 'Buku Tamu Digital' }}
                    </h1>
                    <p class="text-white/85 mt-2">
                        {{ $appSetting->institution_name ?? 'Diskominfo Kabupaten Bogor' }}
                    </p>
                </div>

            </div>
        </div>
    </header>

    {{-- MAIN (FORM TIDAK NAIK KE HEADER, NO -mt) --}}
    <main class="bg-slate-100 py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 fade-up delay-2">
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100">
                <div class="p-6 sm:p-8">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gradient-to-r from-[#0b4aa6] via-[#0b63b9] to-[#0f7a86]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center text-white/90 text-sm">
            © {{ now()->year }}
            {{ $appSetting->institution_name ?? 'Diskominfo Kabupaten Bogor' }}
        </div>
    </footer>

</body>
</html>

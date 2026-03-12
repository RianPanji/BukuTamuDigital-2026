<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $appSetting->app_name ?? config('app.name', 'Buku Tamu Digital') }} — Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">

    {{-- Background decor --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-slate-50 to-slate-100"></div>
        <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-indigo-100 blur-3xl opacity-60"></div>
        <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-emerald-100 blur-3xl opacity-60"></div>
    </div>

    <main class="min-h-screen flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">

            {{-- Header brand --}}
            <div class="flex items-center gap-3 justify-center mb-6">
                <div class="w-12 h-12 rounded-2xl bg-white border shadow-sm overflow-hidden flex items-center justify-center">
                    @if(!empty($appSetting?->logo_path))
                        <img src="{{ asset('storage/' . $appSetting->logo_path) }}" class="w-full h-full object-cover" alt="logo">
                    @else
                        <span class="text-xs text-slate-500">LOGO</span>
                    @endif
                </div>
                <div class="text-left">
                    <div class="text-lg font-bold leading-tight">
                        {{ $appSetting->app_name ?? 'Buku Tamu Digital' }}
                    </div>
                    <div class="text-xs text-slate-500">
                        {{ $appSetting->institution_name ?? 'Diskominfo Kabupaten Bogor' }}
                    </div>
                </div>
            </div>

            {{-- Card --}}
            <div class="bg-white border rounded-3xl shadow-sm overflow-hidden">
                <div class="px-6 pt-6 pb-4 border-b">
                    <h1 class="text-xl font-bold">Masuk</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Gunakan akun petugas/super admin untuk mengelola data kunjungan.
                    </p>
                </div>

                <div class="p-6">
                    @yield('content')
                </div>
            </div>

            <div class="text-center text-xs text-slate-500 mt-6">
                {{ $appSetting->footer_text ?? ('© ' . now()->year . ' Diskominfo Kabupaten Bogor') }}
            </div>

        </div>
    </main>

</body>
</html>

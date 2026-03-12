@extends('layouts.auth')

@section('content')

    {{-- Status session (misal: reset password berhasil) --}}
    @if (session('status'))
        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <div class="font-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">
                Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="contoh: admin@diskominfo.go.id"
                   class="mt-1 w-full rounded-2xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">
                Password
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="mt-1 w-full rounded-2xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
        </div>

        {{-- Remember + forgot --}}
        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember"
                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm font-semibold text-slate-700 hover:text-slate-900 underline underline-offset-4">
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- Button --}}
        <button type="submit"
                class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-white font-semibold hover:bg-slate-800 active:bg-slate-900 transition">
            Log In
        </button>

        {{-- Hint --}}
        <div class="text-xs text-slate-500 text-center">
            Jika tidak memiliki akun, hubungi Super Admin.
        </div>
    </form>

@endsection

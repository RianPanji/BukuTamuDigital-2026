@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Kunjungan Berlangsung</h1>
            <p class="text-sm text-slate-600 mt-1">Daftar tamu yang sudah check-in dan belum check-out.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="mt-6 bg-white border rounded-2xl p-5 shadow-sm">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <div class="w-full sm:max-w-lg">
                <input type="text"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Cari nama / kode / tujuan..."
                       class="w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Cari
                </button>
                <a href="{{ route('admin.ongoing.index') }}"
                   class="px-4 py-2 rounded-xl border font-semibold hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-600 border-b">
                        <th class="py-3 pr-4">Jam Masuk</th>
                        <th class="py-3 pr-4">Kode</th>
                        <th class="py-3 pr-4">Tamu</th>
                        <th class="py-3 pr-4">Tujuan</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($visits as $visit)
                        <tr>
                            <td class="py-4 pr-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-900">
                                    {{ $visit->check_in_at ? $visit->check_in_at->format('d/m/Y H:i') : '-' }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $visit->check_in_at ? $visit->check_in_at->diffForHumans() : '' }}
                                </div>
                            </td>

                            <td class="py-4 pr-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $visit->code }}</div>
                            </td>

                            <td class="py-4 pr-4">
                                <div class="font-semibold text-slate-900">{{ $visit->guest_name }}</div>
                                <div class="text-xs text-slate-500">{{ $visit->guest_phone }}</div>
                            </td>

                            <td class="py-4 pr-4">
                                <div class="text-slate-800 line-clamp-2">
                                    {{ $visit->purpose ?: '-' }}
                                </div>
                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $visit->guest_institution }}
                                </div>
                            </td>

                            <td class="py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.ongoing.show', $visit) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-xl border font-semibold hover:bg-slate-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-500">
                                Tidak ada kunjungan berlangsung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $visits->links() }}
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('content')
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pengajuan Masuk</h1>
        <p class="text-slate-600 mt-1">Daftar kunjungan dengan status <span class="font-semibold">DIAJUKAN</span>.</p>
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

    <div class="mt-6 bg-white border rounded-2xl p-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <input type="text" name="q" value="{{ $q ?? '' }}"
                   placeholder="Cari: nama / no hp / instansi / kode..."
                   class="w-full sm:w-[420px] rounded-xl border-slate-200 bg-slate-50/60 px-4 py-3
                          focus:border-slate-300 focus:ring-slate-300">

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                Cari
            </button>

            <a href="{{ route('admin.submissions.index') }}"
               class="px-6 py-3 rounded-xl border border-slate-200 bg-white font-semibold hover:bg-slate-50 text-center">
                Reset
            </a>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead>
                    <tr class="text-left text-slate-500 text-sm border-b">
                        <th class="py-3 px-4 font-semibold">Waktu</th>
                        <th class="py-3 px-4 font-semibold">Kode</th>
                        <th class="py-3 px-4 font-semibold">Nama</th>
                        <th class="py-3 px-4 font-semibold">Instansi</th>
                        <th class="py-3 px-4 font-semibold">Tujuan</th>
                        <th class="py-3 px-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $visit)
                        <tr class="border-b last:border-b-0">
                            <td class="py-4 px-4 text-sm text-slate-700">
                                {{ $visit->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="py-4 px-4 text-sm font-semibold text-slate-900">
                                {{ $visit->code }}
                            </td>

                            <td class="py-4 px-4">
                                <div class="text-sm font-semibold text-slate-900">{{ $visit->guest_name }}</div>
                                <div class="text-xs text-slate-500">{{ $visit->guest_phone }}</div>
                            </td>

                            <td class="py-4 px-4 text-sm text-slate-700">
                                {{ $visit->guest_institution }}
                            </td>

                            <td class="py-4 px-4 text-sm text-slate-700">
                                {{ \Illuminate\Support\Str::limit($visit->purpose, 60) }}
                            </td>

                            <td class="py-4 px-4">
                                <a href="{{ route('admin.submissions.show', $visit) }}"
                                   class="inline-flex items-center justify-center px-5 py-2 rounded-xl border border-slate-200
                                          bg-white font-semibold hover:bg-slate-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">
                                Tidak ada pengajuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $visits->links() }}
        </div>
    </div>
@endsection

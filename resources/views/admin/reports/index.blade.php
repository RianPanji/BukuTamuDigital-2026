@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Laporan</h1>
            <p class="text-sm text-slate-600 mt-1">Export laporan kunjungan ke Excel / PDF berdasarkan filter.</p>
        </div>
        <div class="text-sm text-slate-500">
            {{ now()->format('d F Y') }}
        </div>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-500">Pencarian</label>
                <input type="text" name="q" value="{{ $q }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                       placeholder="kode / nama / no hp / instansi">
            </div>

            <div>
                <label class="block text-xs text-slate-500">Status</label>
                <select name="status"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="" @selected($status==='')>Semua</option>
                    <option value="diajukan" @selected($status==='diajukan')>Diajukan</option>
                    <option value="diterima" @selected($status==='diterima')>Diterima</option>
                    <option value="ditolak" @selected($status==='ditolak')>Ditolak</option>
                </select>
            </div>

            <div>
                <label class="block text-xs text-slate-500">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
            </div>

            <div>
                <label class="block text-xs text-slate-500">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
            </div>

            <div class="md:col-span-5 flex flex-wrap items-center gap-2 pt-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reports.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Reset
                </a>

                <div class="flex-1"></div>

                <div class="text-sm text-slate-600">
                    Total data sesuai filter: <span class="font-bold">{{ $total }}</span>
                </div>

                <a href="{{ route('admin.reports.export.excel', request()->query()) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700">
                    Export Excel
                </a>

                <a href="{{ route('admin.reports.export.pdf', request()->query()) }}"
                   class="px-4 py-2 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700">
                    Export PDF
                </a>
            </div>
        </form>
    </div>

    <div class="mt-4 bg-white border rounded-2xl p-4 shadow-sm overflow-x-auto">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-lg font-bold">Preview (10 data terbaru)</div>
                <div class="text-sm text-slate-600">Untuk memastikan filter sudah benar sebelum export.</div>
            </div>
        </div>

        <table class="w-full text-sm mt-4">
            <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="py-3 pr-3">Waktu</th>
                <th class="py-3 pr-3">Kode</th>
                <th class="py-3 pr-3">Nama</th>
                <th class="py-3 pr-3">Instansi</th>
                <th class="py-3 pr-3">Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($preview as $v)
                <tr class="border-b last:border-b-0">
                    <td class="py-3 pr-3 whitespace-nowrap">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 pr-3 font-semibold whitespace-nowrap">{{ $v->code }}</td>
                    <td class="py-3 pr-3">{{ $v->guest_name }}</td>
                    <td class="py-3 pr-3">{{ $v->guest_institution }}</td>
                    <td class="py-3 pr-3 whitespace-nowrap">{{ strtoupper($v->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-slate-500">
                        Data tidak ditemukan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

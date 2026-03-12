@extends('layouts.admin')

@section('content')
@vite(['resources/js/pages/admin-statistics.js'])

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header & Filter --}}
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Statistik Kunjungan</h1>
            <p class="text-sm text-slate-500 mt-1">Grafik dan ringkasan data berdasarkan rentang tanggal.</p>
        </div>

        <form method="GET" action="{{ route('admin.statistics.index') }}"
              class="flex flex-col sm:flex-row gap-2 sm:items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Dari</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="w-full rounded-xl border-slate-300 focus:border-blue-400 focus:ring-blue-400 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="w-full rounded-xl border-slate-300 focus:border-blue-400 focus:ring-blue-400 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                        class="h-[42px] px-5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-700 transition">
                    Terapkan
                </button>
                <a href="{{ route('admin.statistics.pdf', ['from' => $from, 'to' => $to]) }}"
                   class="h-[42px] inline-flex items-center px-5 rounded-xl border border-slate-200 bg-white text-sm font-bold hover:bg-slate-50 transition">
                    Download PDF
                </a>
            </div>
        </form>
    </div>

    {{-- Stat Cards --}}
    @php
        $totalKunjungan = collect($charts['status']['values'])->sum();
        $diterima = collect($tables['byStatus'])->firstWhere('status', 'diterima')?->total ?? 0;
        $diajukan = collect($tables['byStatus'])->firstWhere('status', 'diajukan')?->total ?? 0;
        $ditolak  = collect($tables['byStatus'])->firstWhere('status', 'ditolak')?->total  ?? 0;
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border shadow-sm p-5 text-center">
            <div class="text-3xl font-extrabold text-slate-900">{{ $totalKunjungan }}</div>
            <div class="text-xs text-slate-500 mt-1">Total Kunjungan</div>
        </div>
        <div class="bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm p-5 text-center">
            <div class="text-3xl font-extrabold text-emerald-700">{{ $diterima }}</div>
            <div class="text-xs text-emerald-600 mt-1">Diterima</div>
        </div>
        <div class="bg-amber-50 rounded-2xl border border-amber-100 shadow-sm p-5 text-center">
            <div class="text-3xl font-extrabold text-amber-700">{{ $diajukan }}</div>
            <div class="text-xs text-amber-600 mt-1">Diajukan</div>
        </div>
        <div class="bg-rose-50 rounded-2xl border border-rose-100 shadow-sm p-5 text-center">
            <div class="text-3xl font-extrabold text-rose-700">{{ $ditolak }}</div>
            <div class="text-xs text-rose-600 mt-1">Ditolak</div>
        </div>
    </div>

    {{-- Charts Row 1: Line + Doughnut --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Kunjungan per Hari --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-1">Kunjungan per Hari</div>
            <div class="text-xs text-slate-400 mb-4">Trend jumlah kunjungan pada rentang tanggal yang dipilih</div>
            <div class="h-64">
                <canvas id="chartPerDay"></canvas>
            </div>
        </div>

        {{-- Komposisi Status --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-1">Komposisi Status</div>
            <div class="text-xs text-slate-400 mb-4">Perbandingan status kunjungan pada periode ini</div>
            <div class="h-64">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>

    </div>

    {{-- Charts Row 2: Bidang + Jam --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Top 10 Bidang/Unit --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-1">Top 10 Bidang/Unit yang Dikunjungi</div>
            <div class="text-xs text-slate-400 mb-4">Bidang mana yang paling banyak menerima tamu</div>
            <div class="h-72">
                <canvas id="chartDept"></canvas>
            </div>
        </div>

        {{-- Distribusi Jam Kunjungan --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-1">Jam Tersibuk</div>
            <div class="text-xs text-slate-400 mb-4">Distribusi kunjungan berdasarkan jam — warna gelap = tersibuk</div>
            <div class="h-72">
                <canvas id="chartHour"></canvas>
            </div>
        </div>

    </div>

    {{-- Tabel Ringkasan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Ringkasan Status --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-4">Ringkasan Status</div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-400 border-b text-xs uppercase tracking-wide">
                        <th class="pb-2">Status</th>
                        <th class="pb-2">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($tables['byStatus'] as $row)
                        @php
                            $badge = match($row->status) {
                                'diterima' => 'bg-emerald-50 text-emerald-700',
                                'ditolak'  => 'bg-rose-50 text-rose-700',
                                default    => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr>
                            <td class="py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                            <td class="py-3 font-bold text-slate-800">{{ $row->total }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-slate-400 text-sm">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Top Bidang/Unit --}}
        <div class="bg-white border rounded-2xl p-5 shadow-sm">
            <div class="font-extrabold text-slate-900 mb-4">Top Bidang/Unit</div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-400 border-b text-xs uppercase tracking-wide">
                        <th class="pb-2">Bidang</th>
                        <th class="pb-2">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($tables['byDepartment'] as $row)
                        <tr>
                            <td class="py-3 text-slate-700">{{ $row->name }}</td>
                            <td class="py-3 font-bold text-slate-800">{{ $row->total }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-slate-400 text-sm">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- Data untuk Chart — wajib ada sebelum JS dieksekusi --}}
<script>
    window.__STATISTICS__ = {
        perDay:  @json($charts['perDay']),
        status:  @json($charts['status']),
        dept:    @json($charts['dept']),
        hour:    @json($charts['hour']),
    };
</script>
@endsection
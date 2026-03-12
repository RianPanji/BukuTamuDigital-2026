@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- BOX METRICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="{{ route('admin.submissions.index') }}"
               class="bg-white border rounded-2xl p-5 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-500">Pengajuan Masuk</div>
                        <div class="text-3xl font-bold mt-1">{{ $countSubmitted }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-xl">
                        📩
                    </div>
                </div>
                <div class="text-xs text-slate-500 mt-3">Status: <b>DIAJUKAN</b></div>
            </a>

            <a href="{{ route('admin.visits.index', ['status' => 'diterima']) }}"
               class="bg-white border rounded-2xl p-5 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-500">Diterima</div>
                        <div class="text-3xl font-bold mt-1">{{ $countAccepted }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-xl">
                        ✅
                    </div>
                </div>
                <div class="text-xs text-slate-500 mt-3">Status: <b>DITERIMA</b></div>
            </a>

            <a href="{{ route('admin.visits.index', ['status' => 'ditolak']) }}"
               class="bg-white border rounded-2xl p-5 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-500">Ditolak</div>
                        <div class="text-3xl font-bold mt-1">{{ $countRejected }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-xl">
                        ❌
                    </div>
                </div>
                <div class="text-xs text-slate-500 mt-3">Status: <b>DITOLAK</b></div>
            </a>

            <a href="{{ route('admin.visits.index') }}"
               class="bg-white border rounded-2xl p-5 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-500">Total Kunjungan</div>
                        <div class="text-3xl font-bold mt-1">{{ $countTotal }}</div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-xl">
                        📌
                    </div>
                </div>
                <div class="text-xs text-slate-500 mt-3">Semua status</div>
            </a>
        </div>

        {{-- GRID CONTENT --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            {{-- PENGAJUAN TERBARU --}}
            <div class="bg-white border rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b flex items-center justify-between">
                    <div>
                        <div class="font-bold">Pengajuan Terbaru</div>
                        <div class="text-xs text-slate-500">Menampilkan pengajuan status <b>DIAJUKAN</b></div>
                    </div>
                    <a href="{{ route('admin.submissions.index') }}"
                       class="text-sm font-semibold px-3 py-2 rounded-xl border hover:bg-slate-50">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="text-left font-semibold px-4 py-3">Kode</th>
                            <th class="text-left font-semibold px-4 py-3">Nama</th>
                            <th class="text-left font-semibold px-4 py-3">Bidang</th>
                            <th class="text-left font-semibold px-4 py-3">Waktu</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($latestSubmissions as $v)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-semibold">{{ $v->code }}</td>
                                <td class="px-4 py-3">{{ $v->guest_name }}</td>
                                <td class="px-4 py-3">{{ $v->department?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.submissions.show', $v->id) }}"
                                       class="text-sm font-semibold px-3 py-2 rounded-xl border hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t">
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                    Belum ada pengajuan masuk.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RIWAYAT KUNJUNGAN TERBARU --}}
            <div class="bg-white border rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b flex items-center justify-between">
                    <div>
                        <div class="font-bold">Kunjungan Terbaru</div>
                        <div class="text-xs text-slate-500">Menampilkan data kunjungan terbaru (semua status)</div>
                    </div>
                    <a href="{{ route('admin.visits.index') }}"
                       class="text-sm font-semibold px-3 py-2 rounded-xl border hover:bg-slate-50">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="text-left font-semibold px-4 py-3">Kode</th>
                            <th class="text-left font-semibold px-4 py-3">Nama</th>
                            <th class="text-left font-semibold px-4 py-3">Status</th>
                            <th class="text-left font-semibold px-4 py-3">Waktu</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($latestVisits as $v)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-semibold">{{ $v->code }}</td>
                                <td class="px-4 py-3">{{ $v->guest_name }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badgeClass = match($v->status) {
                                            'diajukan' => 'bg-amber-100 text-amber-800',
                                            'diterima' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak'  => 'bg-rose-100 text-rose-800',
                                            default    => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $badgeClass }}">
                                        {{ strtoupper($v->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr class="border-t">
                                <td colspan="4" class="px-4 py-6 text-center text-slate-500">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection

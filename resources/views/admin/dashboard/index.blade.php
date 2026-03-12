@extends('layouts.admin')

@section('content')
    @vite(['resources/js/pages/admin-dashboard.js'])

    <div class="space-y-6">

        {{-- Judul --}}
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Selamat datang kembali, {{ auth()->user()->name ?? 'Admin' }} 👋
            </h1>
            <p class="text-slate-500 mt-1">Ringkasan aktivitas buku tamu hari ini.</p>
        </div>

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Kunjungan Hari Ini --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5 flex items-start justify-between">
                <div>
                    <div class="text-sm text-slate-500 font-medium">Kunjungan Hari Ini</div>
                    <div class="text-4xl font-bold text-slate-900 mt-1">{{ number_format($todayCount) }}</div>
                    <div class="text-sm mt-2 text-slate-500">Total kunjungan masuk hari ini</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>

            {{-- Kunjungan Bulan Ini --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5 flex items-start justify-between">
                <div>
                    <div class="text-sm text-slate-500 font-medium">Kunjungan Bulan Ini</div>
                    <div class="text-4xl font-bold text-slate-900 mt-1">{{ number_format($monthCount) }}</div>
                    <div class="text-sm mt-2 text-slate-500">Total kunjungan bulan berjalan</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h1m8-4a4 4 0 10-8 0 4 4 0 008 0zm6 2a3 3 0 10-6 0 3 3 0 006 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Menunggu Verifikasi --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5 flex items-start justify-between">
                <div>
                    <div class="text-sm text-slate-500 font-medium">Menunggu Verifikasi</div>
                    <div class="text-4xl font-bold text-slate-900 mt-1">{{ number_format($pendingCount) }}</div>
                    <div class="text-sm mt-2 text-slate-500">Pengajuan status: diajukan</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Total Keseluruhan --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5 flex items-start justify-between">
                <div>
                    <div class="text-sm text-slate-500 font-medium">Total Keseluruhan</div>
                    <div class="text-4xl font-bold text-slate-900 mt-1">{{ number_format($totalCount) }}</div>
                    <div class="text-sm mt-2 text-slate-500">Semua data sejak awal</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Grafik Baris 1: Line + Doughnut --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

            {{-- Line Chart --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5">
                <div class="mb-4">
                    <div class="text-xl font-bold text-slate-900">Grafik Kunjungan 7 Hari Terakhir</div>
                    <div class="text-slate-500 text-sm">Trend jumlah kunjungan per hari</div>
                </div>
                <div class="h-64">
                    <canvas id="chartLast7Days"></canvas>
                </div>
            </div>

            {{-- Doughnut Chart --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5">
                <div class="mb-4">
                    <div class="text-xl font-bold text-slate-900">Distribusi Status Kunjungan</div>
                    <div class="text-slate-500 text-sm">Ringkasan status pada bulan ini</div>
                </div>
                <div class="h-48 flex items-center justify-center">
                    <canvas id="chartStatus"></canvas>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-2 text-center text-sm">
                    <div class="bg-emerald-50 rounded-xl py-3">
                        <div class="font-bold text-emerald-700 text-xl">{{ $statusCounts['diterima'] ?? 0 }}</div>
                        <div class="text-emerald-600 text-xs mt-1">Diterima</div>
                    </div>
                    <div class="bg-amber-50 rounded-xl py-3">
                        <div class="font-bold text-amber-700 text-xl">{{ $statusCounts['diajukan'] ?? 0 }}</div>
                        <div class="text-amber-600 text-xs mt-1">Diajukan</div>
                    </div>
                    <div class="bg-rose-50 rounded-xl py-3">
                        <div class="font-bold text-rose-700 text-xl">{{ $statusCounts['ditolak'] ?? 0 }}</div>
                        <div class="text-rose-600 text-xs mt-1">Ditolak</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tamu Terbaru + Aksi Cepat --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

            {{-- Tabel Kunjungan Terbaru --}}
            <div class="bg-white rounded-2xl border shadow-sm overflow-hidden xl:col-span-2">
                <div class="p-5 flex items-center justify-between border-b">
                    <div>
                        <div class="text-xl font-bold text-slate-900">Kunjungan Terbaru</div>
                        <div class="text-slate-500 text-sm">Daftar pengajuan terbaru yang masuk</div>
                    </div>
                    <a href="{{ route('admin.visits.index') }}"
                       class="px-4 py-2 rounded-xl border bg-white hover:bg-slate-50 font-semibold text-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50 text-slate-600 text-sm">
                        <tr>
                            <th class="text-left px-5 py-3">NAMA</th>
                            <th class="text-left px-5 py-3">INSTANSI</th>
                            <th class="text-left px-5 py-3">WAKTU</th>
                            <th class="text-left px-5 py-3">STATUS</th>
                            <th class="text-left px-5 py-3">AKSI</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y">
                        @forelse($latestVisits as $v)
                            @php
                                $initials = collect(explode(' ', $v->guest_name))
                                    ->filter()->take(2)
                                    ->map(fn($w) => strtoupper(mb_substr($w,0,1)))
                                    ->join('');
                                $badge = match($v->status) {
                                    'diterima' => 'bg-emerald-50 text-emerald-700',
                                    'ditolak'  => 'bg-rose-50 text-rose-700',
                                    default    => 'bg-amber-50 text-amber-800',
                                };
                                $statusText = match($v->status) {
                                    'diterima' => 'Diterima',
                                    'ditolak'  => 'Ditolak',
                                    default    => 'Diajukan',
                                };
                            @endphp
                            <tr class="text-sm hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center">
                                            {{ $initials ?: 'GT' }}
                                        </div>
                                        <div class="font-semibold text-slate-900">{{ $v->guest_name }}</div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $v->guest_institution }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.visits.show', $v->id) }}"
                                       class="inline-flex items-center justify-center w-9 h-9 rounded-xl border hover:bg-slate-50">
                                        <svg class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Aksi Cepat --}}
            <div class="bg-white rounded-2xl border shadow-sm p-5">
                <div class="text-xl font-bold text-slate-900">Aksi Cepat</div>
                <div class="text-slate-500 text-sm mb-4">Shortcut untuk menu yang sering dipakai</div>
                <div class="space-y-3">
                    <a href="{{ route('admin.submissions.index') }}" class="block border rounded-2xl p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center">
                                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Verifikasi Pengajuan</div>
                                <div class="text-sm text-slate-500">Proses pengajuan yang masuk</div>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('admin.visits.index') }}" class="block border rounded-2xl p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h1m8-4a4 4 0 10-8 0 4 4 0 008 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Lihat Data Kunjungan</div>
                                <div class="text-sm text-slate-500">Cari & filter data kunjungan</div>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="block border rounded-2xl p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-8 0h8m-8 0H7a2 2 0 01-2-2V7a2 2 0 012-2h6l4 4v6a2 2 0 01-2 2h-1"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">Unduh Laporan</div>
                                <div class="text-sm text-slate-500">Export PDF / Excel</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        {{-- Data untuk Chart --}}
        <script>
            window.__DASHBOARD__ = {
                trendLabels:  @json($trendLabels),
                trendValues:  @json($trendValues),
                statusCounts: @json($statusCounts),

            }
        </script>
    </div>
@endsection
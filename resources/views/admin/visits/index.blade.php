@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Data Kunjungan</h1>
                <p class="text-sm text-slate-600 mt-1">Semua data kunjungan masuk, diterima, ditolak, selesai.</p>
            </div>

            <form method="GET" action="{{ route('admin.visits.index') }}" class="flex flex-col sm:flex-row gap-2">
                <input type="date" name="from" value="{{ $from ?? '' }}"
                       class="rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                <input type="date" name="to" value="{{ $to ?? '' }}"
                       class="rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">

                <select name="status"
                        class="rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="">Semua Status</option>
                    <option value="diajukan" @selected(($status ?? '') === 'diajukan')>Diajukan</option>
                    <option value="diterima" @selected(($status ?? '') === 'diterima')>Diterima</option>
                    <option value="ditolak" @selected(($status ?? '') === 'ditolak')>Ditolak</option>
                    <option value="selesai" @selected(($status ?? '') === 'selesai')>Selesai</option>
                </select>

                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari kode/nama/instansi..."
                       class="rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">

                <button type="submit"
                        class="rounded-xl bg-slate-900 text-white px-4 py-2 font-semibold hover:bg-slate-800 transition">
                    Filter
                </button>

                <a href="{{ route('admin.visits.index') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-50 transition text-center">
                    Reset
                </a>
            </form>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b">
                        <tr class="text-left text-slate-600">
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Nama</th>
                            <th class="px-4 py-3 font-semibold">Instansi</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($visits as $visit)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ $visit->code }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $visit->guest_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $visit->guest_phone }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    {{ $visit->guest_institution }}
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = match($visit->status) {
                                            'diajukan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'diterima' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'ditolak'  => 'bg-red-50 text-red-700 border-red-200',
                                            'selesai'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            default    => 'bg-slate-50 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full border text-xs font-bold {{ $badge }}">
                                        {{ strtoupper($visit->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $visit->created_at?->format('d/m/Y H:i') }}
                                </td>

                                {{-- ✅ AKSI: DETAIL + DELETE ICON SAMPAH MERAH --}}
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.visits.show', $visit) }}"
                                           class="inline-flex items-center px-3 py-2 rounded-xl border border-slate-200
                                                  text-slate-700 font-semibold hover:bg-slate-50 transition">
                                            Detail
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.visits.destroy', $visit) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus data kunjungan ini? Data tidak bisa dikembalikan.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-10 h-10 rounded-xl
                                                           border border-red-200 text-red-600
                                                           hover:bg-red-50 hover:border-red-300 transition"
                                                    title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="w-5 h-5"
                                                     fill="none"
                                                     viewBox="0 0 24 24"
                                                     stroke="currentColor">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-6 0V5a1 1 0 011-1h4a1 1 0 011 1v2" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-4 border-t bg-white">
                {{ $visits->links() }}
            </div>
        </div>
    </div>
@endsection

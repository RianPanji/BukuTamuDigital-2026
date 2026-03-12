@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Log Aktivitas</h1>
            <p class="text-sm text-slate-600 mt-1">Audit trail perubahan status kunjungan (siapa, kapan, catatan).</p>
        </div>
        <div class="text-sm text-slate-500">
            {{ now()->format('d F Y') }}
        </div>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-500">Pencarian</label>
                <input type="text" name="q" value="{{ $q }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                       placeholder="kode / nama / no hp / instansi">
            </div>

            <div>
                <label class="block text-xs text-slate-500">Aksi/Status</label>
                <select name="action"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="">Semua</option>
                    <option value="diajukan" @selected($action === 'diajukan')>Diajukan</option>
                    <option value="diterima" @selected($action === 'diterima')>Diterima</option>
                    <option value="ditolak" @selected($action === 'ditolak')>Ditolak</option>
                </select>
            </div>

            <div>
                <label class="block text-xs text-slate-500">User</label>
                <select name="user_id"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="">Semua</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected((string)$userId === (string)$u->id)>
                            {{ $u->name }} ({{ strtoupper($u->role) }})
                        </option>
                    @endforeach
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

            <div class="md:col-span-6 flex flex-wrap gap-2 pt-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.activity-logs.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="mt-4 bg-white border rounded-2xl p-4 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="py-3 pr-3">Waktu</th>
                <th class="py-3 pr-3">Kunjungan</th>
                <th class="py-3 pr-3">Perubahan</th>
                <th class="py-3 pr-3">Oleh</th>
                <th class="py-3 pr-3">Catatan</th>
            </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                @php
                    $to = $log->to_status ?? '-';
                    $badge = match($to) {
                        'diajukan' => 'bg-yellow-50 border-yellow-200 text-yellow-700',
                        'diterima' => 'bg-green-50 border-green-200 text-green-700',
                        'ditolak' => 'bg-red-50 border-red-200 text-red-700',
                        default => 'bg-slate-50 border-slate-200 text-slate-700'
                    };
                @endphp

                <tr class="border-b last:border-b-0">
                    <td class="py-3 pr-3 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>

                    <td class="py-3 pr-3">
                        <div class="font-semibold">{{ $log->visit?->code ?? '-' }}</div>
                        <div class="text-xs text-slate-500">
                            {{ $log->visit?->guest_name ?? '-' }} • {{ $log->visit?->guest_institution ?? '-' }}
                        </div>
                    </td>

                    <td class="py-3 pr-3 whitespace-nowrap">
                        <div class="text-xs text-slate-500">Dari: {{ $log->from_status ?? '-' }}</div>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border {{ $badge }}">
                            Ke: {{ strtoupper($to) }}
                        </span>
                    </td>

                    <td class="py-3 pr-3">
                        <div class="font-semibold">
                            {{ $log->user?->name ?? 'Tamu (QR Form)' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $log->user?->role ? strtoupper($log->user->role) : '-' }}
                        </div>
                    </td>

                    <td class="py-3 pr-3">
                        <div class="whitespace-pre-line text-slate-700">
                            {{ $log->note ?? '-' }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-slate-500">
                        Log belum ada.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection

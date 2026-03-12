@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Detail Kunjungan</h1>
            <p class="text-sm text-slate-600 mt-1">
                Kode: <span class="font-semibold">{{ $visit->code }}</span>
            </p>
        </div>

        <a href="{{ route('admin.visits.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-6">
        {{-- KIRI --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white border rounded-2xl p-4 shadow-sm">
                <div class="font-semibold">Data Tamu</div>

                <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                    <div>
                        <div class="text-slate-500 text-xs">Nama</div>
                        <div class="font-semibold">{{ $visit->guest_name }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 text-xs">Instansi</div>
                        <div class="font-semibold">{{ $visit->guest_institution }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 text-xs">No HP</div>
                        <div class="font-semibold">{{ $visit->guest_phone }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 text-xs">Email</div>
                        <div class="font-semibold">{{ $visit->guest_email ?? '-' }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="text-slate-500 text-xs">Alamat</div>
                        <div class="font-semibold">{{ $visit->guest_address ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white border rounded-2xl p-4 shadow-sm">
                <div class="font-semibold">Tujuan Kunjungan</div>

                <div class="mt-3 text-sm">
                    <div class="text-slate-500 text-xs">Bertemu</div>
                    <div class="font-semibold">
                        {{ $visit->department?->name ?? '-' }}
                        @if($visit->employee) — {{ $visit->employee->name }} @endif
                    </div>

                    <div class="mt-3 text-slate-500 text-xs">Alasan/Tujuan</div>
                    <div class="font-semibold whitespace-pre-line">{{ $visit->purpose }}</div>
                </div>
            </div>
        </div>

        {{-- KANAN --}}
        <div class="space-y-4">
            <div class="bg-white border rounded-2xl p-4 shadow-sm">
                <div class="font-semibold">Foto</div>
                <div class="mt-3">
                    @if($visit->photo_path)
                        <img src="{{ asset('storage/'.$visit->photo_path) }}" class="w-full rounded-xl border" alt="Foto Tamu">
                    @else
                        <div class="text-sm text-slate-500">Tidak ada foto.</div>
                    @endif
                </div>
            </div>

            <div class="bg-white border rounded-2xl p-4 shadow-sm">
                <div class="font-semibold">Tanda Tangan</div>
                <div class="mt-3">
                    @if($visit->signature_path)
                        <img src="{{ asset('storage/'.$visit->signature_path) }}" class="w-full rounded-xl border bg-white" alt="Tanda Tangan">
                    @else
                        <div class="text-sm text-slate-500">Tidak ada tanda tangan.</div>
                    @endif
                </div>
            </div>

            <div class="bg-white border rounded-2xl p-4 shadow-sm">
                <div class="font-semibold">Status & Waktu</div>

                <div class="mt-2">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border bg-slate-50 border-slate-200 text-slate-700">
                        {{ strtoupper($visit->status) }}
                    </span>
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Dibuat: {{ $visit->created_at->format('d/m/Y H:i') }}
                </div>

                <div class="text-xs text-slate-500 mt-1">
                    Jam Masuk: {{ $visit->processed_at ? $visit->processed_at->format('d/m/Y H:i') : '-' }}
                </div>

                <div class="text-xs text-slate-500 mt-1">
                    Jam Keluar: {{ $visit->finished_at ? $visit->finished_at->format('d/m/Y H:i') : '-' }}
                </div>

                <div class="text-xs text-slate-500 mt-1">
                    Petugas: {{ $visit->processor?->name ?? '-' }}
                </div>

                @if($visit->admin_note)
                    <div class="mt-3 rounded-xl border bg-slate-50 p-3 text-xs text-slate-700 whitespace-pre-line">
                        <div class="font-semibold mb-1">Catatan Petugas</div>
                        {{ $visit->admin_note }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

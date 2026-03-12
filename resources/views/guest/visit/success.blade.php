@extends('layouts.guest')

@section('content')
    <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h1 class="text-xl font-bold">Pengajuan Berhasil</h1>
            <p class="text-sm text-slate-600 mt-1">
                Terima kasih, pengajuan kunjungan kamu sudah tercatat. Silakan tunggu petugas memproses.
            </p>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border rounded-2xl p-4">
                    <div class="text-xs text-slate-500">Kode Kunjungan</div>
                    <div class="text-2xl font-bold">{{ $visit->code }}</div>
                </div>
                <div class="border rounded-2xl p-4">
                    <div class="text-xs text-slate-500">Status</div>
                    <div class="text-2xl font-bold uppercase">{{ $visit->status }}</div>
                </div>
            </div>

            <div class="border rounded-2xl p-4">
                <div class="font-semibold mb-2">Ringkasan</div>
                <div class="text-sm text-slate-700 space-y-1">
                    <div><b>Nama:</b> {{ $visit->guest_name }}</div>
                    <div><b>Instansi:</b> {{ $visit->guest_institution }}</div>
                    <div><b>No HP:</b> {{ $visit->guest_phone }}</div>
                    <div class="pt-2"><b>Tujuan:</b><br>{{ $visit->purpose }}</div>
                </div>
            </div>

            <div class="text-sm text-slate-600">
                      </div>

            <div class="pt-2">
                <a href="{{ route('visit.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Isi Form Lagi
                </a>
            </div>
        </div>
    </div>
@endsection

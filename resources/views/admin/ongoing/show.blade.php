@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Detail Kunjungan Berlangsung</h1>
            <p class="text-sm text-slate-600 mt-1">Kode: <span class="font-semibold">{{ $visit->code }}</span></p>
        </div>

        <a href="{{ route('admin.ongoing.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
            Kembali
        </a>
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

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <div class="font-semibold mb-2">Terjadi kesalahan:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-6">
        {{-- KIRI --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                <div class="font-semibold text-slate-900">Data Tamu</div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-xs text-slate-500">Nama</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500">Instansi</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_institution }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500">Telepon</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_phone }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500">Email</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_email ?? '-' }}</div>
                    </div>

                    <div class="md:col-span-2">
                        <div class="text-xs text-slate-500">Tujuan / Alasan</div>
                        <div class="font-semibold text-slate-900 whitespace-pre-line">
                            {{ $visit->purpose }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                <div class="font-semibold text-slate-900">Bukti</div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border rounded-xl p-3">
                        <div class="text-sm font-semibold">Foto</div>
                        <div class="mt-2">
                            @if($visit->photo_path)
                                <img src="{{ asset('storage/'.$visit->photo_path) }}" class="w-full rounded-xl border" alt="Foto Tamu">
                            @else
                                <div class="text-sm text-slate-500">Tidak ada foto.</div>
                            @endif
                        </div>
                    </div>

                    <div class="border rounded-xl p-3">
                        <div class="text-sm font-semibold">Tanda Tangan</div>
                        <div class="mt-2">
                            @if($visit->signature_path)
                                <img src="{{ asset('storage/'.$visit->signature_path) }}" class="w-full rounded-xl border bg-white" alt="Tanda Tangan">
                            @else
                                <div class="text-sm text-slate-500">Tidak ada tanda tangan.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN --}}
        <div class="space-y-4">
            <div class="bg-white border rounded-2xl p-5 shadow-sm">
                <div class="font-semibold text-slate-900">Waktu Kunjungan</div>

                <div class="mt-3 text-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="text-slate-500">Status</div>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border bg-emerald-50 border-emerald-200 text-emerald-700">
                            DITERIMA
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-slate-500">Jam Masuk</div>
                        <div class="font-semibold">
                            {{ $visit->check_in_at ? $visit->check_in_at->format('d/m/Y H:i') : '-' }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-slate-500">Jam Keluar</div>
                        <div class="font-semibold">
                            {{ $visit->check_out_at ? $visit->check_out_at->format('d/m/Y H:i') : '-' }}
                        </div>
                    </div>
                </div>

                <div class="mt-5 border-t pt-4">
                    <div class="text-sm font-semibold text-slate-900">Atur Jam (Manual)</div>

                    <form method="POST" action="{{ route('admin.ongoing.updateTime', $visit) }}" class="mt-3 space-y-3">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-slate-600">Jam Masuk</label>
                            <input type="datetime-local"
                                   name="check_in_at"
                                   value="{{ $visit->check_in_at ? $visit->check_in_at->format('Y-m-d\TH:i') : '' }}"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600">Jam Keluar (opsional)</label>
                            <input type="datetime-local"
                                   name="check_out_at"
                                   value=""
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                            <p class="text-xs text-slate-500 mt-1">
                                Jika diisi, kunjungan otomatis dianggap selesai.
                            </p>
                        </div>

                        <button type="submit"
                                class="w-full px-4 py-3 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                            Simpan Perubahan Jam
                        </button>
                    </form>
                </div>

                <div class="mt-4">
                    <form method="POST" action="{{ route('admin.ongoing.checkout', $visit) }}">
                        @csrf
                        <button type="submit"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 font-semibold hover:bg-slate-50">
                            Checkout Cepat (Sekarang)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

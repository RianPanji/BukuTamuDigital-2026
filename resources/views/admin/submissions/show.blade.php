@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Detail Pengajuan</h1>
            <p class="text-sm text-slate-600 mt-1">Kode: <span class="font-semibold">{{ $visit->code }}</span></p>
        </div>

        <a href="{{ route('admin.submissions.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200
                  bg-white font-semibold hover:bg-slate-50 transition">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            <div class="font-bold mb-2">Terjadi kesalahan:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- KIRI: DATA TAMU --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white border rounded-2xl p-5">
                <div class="text-sm font-extrabold text-slate-900 mb-3">Data Tamu</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-slate-500 text-xs font-semibold">Nama</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_name }}</div>
                    </div>

                    <div>
                        <div class="text-slate-500 text-xs font-semibold">Instansi</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_institution }}</div>
                    </div>

                    <div>
                        <div class="text-slate-500 text-xs font-semibold">Telepon</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_phone }}</div>
                    </div>

                    <div>
                        <div class="text-slate-500 text-xs font-semibold">Email</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_email ?? '-' }}</div>
                    </div>

                    <div class="md:col-span-2">
                        <div class="text-slate-500 text-xs font-semibold">Alamat</div>
                        <div class="font-semibold text-slate-900">{{ $visit->guest_address ?? '-' }}</div>
                    </div>

                    <div class="md:col-span-2">
                        <div class="text-slate-500 text-xs font-semibold">Alasan/Tujuan</div>
                        <div class="font-semibold text-slate-900">
                            {{ $visit->purpose ?: 'Tamu belum mengisi tujuan. (Fallback)' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ ATUR BIDANG & PEGAWAI --}}
            <div class="bg-white border rounded-2xl p-5">
                <div class="font-extrabold text-slate-900 text-sm">Atur Bidang & Pegawai (Diatur oleh Admin/Petugas)</div>

                <form method="POST" action="{{ route('admin.submissions.assign', $visit) }}"
                      class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">
                            Bidang/Unit <span class="text-red-500">*</span>
                        </label>
                        <select name="department_id" id="department_id"
                                class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                                required>
                            <option value="">Pilih Bidang/Unit</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" @selected((int)old('department_id', $visit->department_id) === (int)$dept->id)>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">
                            Pegawai (opsional)
                        </label>
                        <select name="employee_id" id="employee_id"
                                class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                            <option value="">Pilih pegawai</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}"
                                        data-dept="{{ $emp->department_id }}"
                                        @selected((int)old('employee_id', $visit->employee_id) === (int)$emp->id)>
                                    {{ $emp->name }}{{ $emp->position ? ' - '.$emp->position : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="text-xs text-slate-500 mt-2">Pegawai otomatis difilter sesuai bidang yang dipilih.</div>
                    </div>

                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold
                                       hover:bg-slate-800 transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            {{-- ✅ AKSI TERIMA / TOLAK --}}
            <div class="bg-white border rounded-2xl p-5">
                <div class="font-extrabold text-slate-900 text-sm mb-3">Aksi Pengajuan</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    {{-- TERIMA --}}
                    <form method="POST" action="{{ route('admin.submissions.accept', $visit) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">Jam Masuk (opsional)</label>
                            <input type="datetime-local" name="processed_at"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600">Catatan Admin (opsional)</label>
                            <textarea name="admin_note" rows="2"
                                      class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-emerald-600 text-white py-3 font-extrabold hover:bg-emerald-700 transition">
                            Terima Pengajuan
                        </button>
                    </form>

                    {{-- TOLAK --}}
                    <form method="POST" action="{{ route('admin.submissions.reject', $visit) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600">Alasan Tolak (opsional)</label>
                            <textarea name="note" rows="4"
                                      class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-red-600 text-white py-3 font-extrabold hover:bg-red-700 transition">
                            Tolak Pengajuan
                        </button>
                    </form>

                </div>
            </div>

        </div>

        {{-- KANAN: BUKTI --}}
        <div class="space-y-5">

            <div class="bg-white border rounded-2xl p-5">
                <div class="font-extrabold text-slate-900 text-sm mb-3">Bukti Foto</div>
                @if($visit->photo_path)
                    <img src="{{ asset('storage/'.$visit->photo_path) }}"
                         class="w-full rounded-xl border object-cover" alt="Foto">
                @else
                    <div class="text-sm text-slate-500">Tidak ada foto.</div>
                @endif
            </div>

            <div class="bg-white border rounded-2xl p-5">
                <div class="font-extrabold text-slate-900 text-sm mb-3">Tanda Tangan</div>
                @if($visit->signature_path)
                    <img src="{{ asset('storage/'.$visit->signature_path) }}"
                         class="w-full rounded-xl border bg-white object-contain" alt="Tanda tangan">
                @else
                    <div class="text-sm text-slate-500">Tidak ada tanda tangan.</div>
                @endif
            </div>

        </div>

    </div>
</div>

{{-- Filter pegawai by bidang (JS kecil di halaman ini saja) --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const deptSelect = document.getElementById("department_id");
    const empSelect  = document.getElementById("employee_id");
    if (!deptSelect || !empSelect) return;

    function filterEmployees() {
        const deptId = deptSelect.value;
        const options = empSelect.querySelectorAll("option");
        const current = empSelect.value;

        let stillValid = false;

        options.forEach((opt, idx) => {
            if (idx === 0) return;
            const optDept = opt.getAttribute("data-dept");
            const show = !deptId || optDept === deptId;
            opt.style.display = show ? "block" : "none";
            if (show && opt.value === current) stillValid = true;
        });

        if (!stillValid) empSelect.value = "";
    }

    deptSelect.addEventListener("change", filterEmployees);
    filterEmployees();
});
</script>
@endsection

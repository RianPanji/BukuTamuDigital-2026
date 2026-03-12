@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Edit Pegawai</h1>
            <p class="text-sm text-slate-600 mt-1">Perbarui data pegawai.</p>
        </div>

        <a href="{{ route('admin.employees.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
            Kembali
        </a>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-5 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold">Bidang/Unit</label>
                <select name="department_id"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="">-- pilih bidang/unit --</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id) == $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Nama Pegawai</label>
                <input type="text" name="name" value="{{ old('name', $employee->name) }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                @error('name')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Jabatan (opsional)</label>
                <input type="text" name="position" value="{{ old('position', $employee->position) }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                @error('position')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       class="rounded border-slate-300"
                       @checked(old('is_active', $employee->is_active) == true)>
                <label for="is_active" class="text-sm">Aktifkan pegawai</label>
            </div>

            <div class="pt-2 flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Update
                </button>
                <a href="{{ route('admin.employees.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

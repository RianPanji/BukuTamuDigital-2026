@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Edit Bidang/Unit</h1>
            <p class="text-sm text-slate-600 mt-1">Perbarui data bidang/unit.</p>
        </div>

        <a href="{{ route('admin.departments.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
            Kembali
        </a>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-5 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold">Nama Bidang/Unit</label>
                <input type="text" name="name" value="{{ old('name', $department->name) }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                       placeholder="contoh: Sekretariat, Infrastruktur...">
                @error('name')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       class="rounded border-slate-300"
                       @checked(old('is_active', $department->is_active) == true)>
                <label for="is_active" class="text-sm">Aktifkan bidang/unit</label>
            </div>

            <div class="pt-2 flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Update
                </button>
                <a href="{{ route('admin.departments.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

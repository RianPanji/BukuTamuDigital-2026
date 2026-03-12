@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Tambah User</h1>
            <p class="text-sm text-slate-600 mt-1">Buat akun petugas / super admin baru.</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
            Kembali
        </a>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-5 shadow-sm max-w-2xl">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                @error('email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold">Role</label>
                <select name="role"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="petugas" @selected(old('role')==='petugas')>Petugas</option>
                    <option value="super_admin" @selected(old('role')==='super_admin')>Super Admin</option>
                </select>
                @error('role') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-semibold">Password</label>
                    <input type="password" name="password"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    @error('password') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active" checked
                       class="rounded border-slate-300">
                <label for="is_active" class="text-sm">Aktifkan akun</label>
            </div>

            <div class="pt-2 flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Simpan
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

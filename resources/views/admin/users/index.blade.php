@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">User (Petugas)</h1>
            <p class="text-sm text-slate-600 mt-1">Kelola akun petugas & super admin.</p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
            + Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="mt-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl p-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 bg-white border rounded-2xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-500">Pencarian</label>
                <input type="text" name="q" value="{{ $q }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                       placeholder="nama / email">
            </div>

            <div>
                <label class="block text-xs text-slate-500">Status</label>
                <select name="status"
                        class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    <option value="" @selected($status==='')>Semua</option>
                    <option value="active" @selected($status==='active')>Aktif</option>
                    <option value="inactive" @selected($status==='inactive')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}"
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
                <th class="py-3 pr-3">Nama</th>
                <th class="py-3 pr-3">Email</th>
                <th class="py-3 pr-3">Role</th>
                <th class="py-3 pr-3">Status</th>
                <th class="py-3 pr-3">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr class="border-b last:border-b-0">
                    <td class="py-3 pr-3 font-semibold">{{ $u->name }}</td>
                    <td class="py-3 pr-3">{{ $u->email }}</td>
                    <td class="py-3 pr-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border bg-slate-50 border-slate-200 text-slate-700">
                            {{ strtoupper($u->role) }}
                        </span>
                    </td>
                    <td class="py-3 pr-3">
                        @if($u->is_active)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border bg-green-50 border-green-200 text-green-700">
                                AKTIF
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs border bg-red-50 border-red-200 text-red-700">
                                NONAKTIF
                            </span>
                        @endif
                    </td>
                    <td class="py-3 pr-3 whitespace-nowrap flex gap-2">
                        <a href="{{ route('admin.users.edit', $u) }}"
                           class="px-3 py-2 rounded-xl border hover:bg-slate-50 font-semibold">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                    class="px-3 py-2 rounded-xl border font-semibold hover:bg-slate-50">
                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-slate-500">
                        Data user belum ada.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection

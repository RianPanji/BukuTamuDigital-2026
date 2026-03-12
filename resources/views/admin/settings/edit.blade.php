@extends('layouts.admin')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Pengaturan</h1>
            <p class="text-sm text-slate-600 mt-1">Branding instansi: logo, nama instansi, footer, kontak admin.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mt-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl p-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 bg-white border rounded-2xl p-5 shadow-sm max-w-3xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold">Nama Aplikasi</label>
                    <input type="text" name="app_name" value="{{ old('app_name', $setting->app_name) }}"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    @error('app_name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold">Nama Instansi</label>
                    <input type="text" name="institution_name" value="{{ old('institution_name', $setting->institution_name) }}"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    @error('institution_name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold">Alamat (opsional)</label>
                <textarea name="address" rows="3"
                          class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                          placeholder="Alamat instansi...">{{ old('address', $setting->address) }}</textarea>
                @error('address') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold">Email Admin (opsional)</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email', $setting->admin_email) }}"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                    @error('admin_email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold">WhatsApp Admin (opsional)</label>
                    <input type="text" name="admin_whatsapp" value="{{ old('admin_whatsapp', $setting->admin_whatsapp) }}"
                           class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400"
                           placeholder="contoh: 62812xxxxxxx">
                    @error('admin_whatsapp') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold">Footer Text (opsional)</label>
                <input type="text" name="footer_text" value="{{ old('footer_text', $setting->footer_text) }}"
                       class="mt-1 w-full rounded-xl border-slate-300 focus:border-slate-400 focus:ring-slate-400">
                @error('footer_text') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="border rounded-2xl p-4">
                <div class="font-semibold">Logo Instansi (opsional)</div>
                <div class="text-sm text-slate-600">Upload PNG/JPG maks 2MB. Logo akan tampil di admin & PDF laporan.</div>

                <div class="mt-3 flex items-center gap-4">
                    <div class="w-20 h-20 rounded-2xl bg-slate-100 border flex items-center justify-center overflow-hidden">
                        @if($setting->logo_path)
                            <img src="{{ asset('storage/' . $setting->logo_path) }}" class="w-full h-full object-cover" alt="logo">
                        @else
                            <span class="text-slate-400 text-xs">No Logo</span>
                        @endif
                    </div>

                    <div class="flex-1">
                        <input type="file" name="logo" accept="image/*"
                               class="block w-full text-sm text-slate-600">
                        @error('logo') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection

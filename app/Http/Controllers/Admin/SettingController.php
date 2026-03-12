<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::query()->firstOrFail(); // row tunggal
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::query()->firstOrFail();

        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'institution_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_whatsapp' => ['nullable', 'string', 'max:30'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'], // 2MB
        ]);

        // upload logo jika ada
        if ($request->hasFile('logo')) {
            // hapus lama
            if ($setting->logo_path && Storage::disk('public')->exists($setting->logo_path)) {
                Storage::disk('public')->delete($setting->logo_path);
            }

            $path = $request->file('logo')->store('settings', 'public');
            $setting->logo_path = $path;
        }

        $setting->app_name = $validated['app_name'];
        $setting->institution_name = $validated['institution_name'];
        $setting->address = $validated['address'] ?? null;
        $setting->admin_email = $validated['admin_email'] ?? null;
        $setting->admin_whatsapp = $validated['admin_whatsapp'] ?? null;
        $setting->footer_text = $validated['footer_text'] ?? null;

        $setting->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}

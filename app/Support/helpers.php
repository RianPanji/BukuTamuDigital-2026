<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Ambil setting global (row tunggal).
     * - setting() => object Setting
     * - setting('institution_name') => value
     */
    function setting(?string $key = null, $default = null)
    {
        static $cached = null;

        // jika tabel belum ada, kembalikan default tanpa query
        if ($cached === null) {
            if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $cached = new Setting([
                    'app_name' => config('app.name', 'Buku Tamu Digital'),
                    'institution_name' => 'Diskominfo Kabupaten Bogor',
                    'footer_text' => '© ' . date('Y'),
                ]);
            } else {
                try {
                    $cached = Setting::query()->first();
                } catch (\Exception $e) {
                    // jika terjadi error (mis. tabel rusak), fallback
                    $cached = new Setting([
                        'app_name' => config('app.name', 'Buku Tamu Digital'),
                        'institution_name' => 'Diskominfo Kabupaten Bogor',
                        'footer_text' => '© ' . date('Y'),
                    ]);
                }

                if (!$cached) {
                    // fallback kalau tabel kosong
                    $cached = new Setting([
                        'app_name' => config('app.name', 'Buku Tamu Digital'),
                        'institution_name' => 'Diskominfo Kabupaten Bogor',
                        'footer_text' => '© ' . date('Y'),
                    ]);
                }
            }
        }

        if ($key === null) return $cached;

        return data_get($cached, $key, $default);
    }
}

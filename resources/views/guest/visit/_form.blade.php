<form method="POST" action="{{ route('visit.store') }}" class="space-y-8" id="visitForm">
    @csrf

    {{-- GRID INPUT --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Nama --}}
        <div>
            <label class="block text-sm font-semibold text-slate-800">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <div class="mt-2 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    {{-- user icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M20 21a8 8 0 1 0-16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </span>
                <input type="text" name="guest_name" value="{{ old('guest_name') }}"
                       placeholder="Masukkan nama lengkap"
                       class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                              focus:border-slate-300 focus:ring-slate-300"
                       required>
            </div>
        </div>

        {{-- Instansi --}}
        <div>
            <label class="block text-sm font-semibold text-slate-800">
                Instansi/Asal <span class="text-red-500">*</span>
            </label>
            <div class="mt-2 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    {{-- building icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M4 20V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14" stroke="currentColor" stroke-width="2"/>
                        <path d="M18 10h2a2 2 0 0 1 2 2v8" stroke="currentColor" stroke-width="2"/>
                        <path d="M8 8h4M8 12h4M8 16h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3 20h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <input type="text" name="guest_institution" value="{{ old('guest_institution') }}"
                       placeholder="Masukkan instansi atau asal"
                       class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                              focus:border-slate-300 focus:ring-slate-300"
                       required>
            </div>
        </div>

        {{-- Telepon --}}
        <div>
            <label class="block text-sm font-semibold text-slate-800">
                Nomor Telepon <span class="text-red-500">*</span>
            </label>
            <div class="mt-2 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    {{-- phone --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M22 16.92V21a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.08 5.18 2 2 0 0 1 4.06 3h4.11a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L9 10.91a16 16 0 0 0 6 6l1.45-1.23a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"
                              stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
                <input type="text" name="guest_phone" value="{{ old('guest_phone') }}"
                       placeholder="Contoh: 08123456789"
                       class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                              focus:border-slate-300 focus:ring-slate-300"
                       required>
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-semibold text-slate-800">
                Email
            </label>
            <div class="mt-2 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400">
                    {{-- mail --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="2"/>
                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <input type="email" name="guest_email" value="{{ old('guest_email') }}"
                       placeholder="Contoh: nama@email.com"
                       class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                              focus:border-slate-300 focus:ring-slate-300">
            </div>
        </div>

        {{-- Alamat (full) --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-800">
                Alamat
            </label>
            <div class="mt-2 relative">
                <span class="absolute top-3 left-3 text-slate-400">
                    {{-- pin --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M12 22s7-4.5 7-12a7 7 0 1 0-14 0c0 7.5 7 12 7 12Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 11a2 2 0 1 0-2-2 2 2 0 0 0 2 2Z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </span>
                <textarea name="guest_address" rows="3"
                          placeholder="Masukkan alamat lengkap"
                          class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                                 focus:border-slate-300 focus:ring-slate-300">{{ old('guest_address') }}</textarea>
            </div>
        </div>
    </div>

    {{-- TUJUAN --}}
    <div>
        <label class="block text-sm font-semibold text-slate-800">
            Alasan/Tujuan Kunjungan <span class="text-red-500">*</span>
        </label>
        <div class="mt-2 relative">
            <span class="absolute top-3 left-3 text-slate-400">
                {{-- chat --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                    <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4Z"
                          stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </span>
            <textarea name="purpose" rows="4"
                      placeholder="Contoh: Bertemu Pak Ayi terkait koordinasi..."
                      class="w-full rounded-xl border-slate-200 bg-slate-50/60 pl-11 pr-4 py-3
                             focus:border-slate-300 focus:ring-slate-300"
                      required>{{ old('purpose') }}</textarea>
        </div>
    </div>

    {{-- FOTO KAMERA --}}
    <div>
        <label class="block text-sm font-semibold text-slate-800">
            Foto (Kamera) <span class="text-red-500">*</span>
        </label>

        <div class="mt-3 rounded-2xl border border-dashed border-slate-300 bg-slate-50/40 p-5">
            {{-- STATE: idle --}}
            <div id="cameraIdle" class="text-center">
                <div class="mx-auto w-16 h-16 rounded-full bg-[#e6f0ff] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#0b63b9]" viewBox="0 0 24 24" fill="none">
                        <path d="M4 7h3l2-2h6l2 2h3v12H4V7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M12 17a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>
                <p class="mt-4 text-slate-600">Klik tombol di bawah untuk membuka kamera</p>

                <div class="mt-4 flex justify-center">
                    <button type="button" id="btnStartCamera"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#0b63b9] text-white font-semibold shadow-sm hover:bg-[#0a57a2] active:scale-[0.99] transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                            <path d="M4 7h3l2-2h6l2 2h3v12H4V7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M12 17a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Buka Kamera
                    </button>
                </div>
            </div>

            {{-- STATE: loading --}}
            <div id="cameraLoading" class="hidden text-center py-8">
                <div class="mx-auto w-10 h-10 rounded-full border-4 border-slate-200 border-t-[#0b63b9] animate-spin"></div>
                <p class="mt-3 text-slate-600">Membuka kamera...</p>
            </div>

            {{-- STATE: live camera --}}
            <div id="cameraLive" class="hidden">
                <div class="rounded-xl overflow-hidden border bg-black">
                    <video id="cameraVideo" class="w-full h-[240px] sm:h-[320px] object-cover" autoplay playsinline></video>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" id="btnCapture"
                            class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
                        Ambil Foto
                    </button>
                    <button type="button" id="btnCancelCamera"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white font-semibold hover:bg-slate-50 transition">
                        Batal
                    </button>
                </div>
            </div>

            {{-- STATE: preview after captured --}}
            <div id="cameraPreviewWrap" class="hidden">
                <div class="rounded-xl overflow-hidden border bg-white">
                    <img id="photoPreview" class="w-full h-[240px] sm:h-[320px] object-cover" alt="Preview Foto">
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" id="btnRetake"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white font-semibold hover:bg-slate-50 transition">
                        Ambil Ulang
                    </button>
                </div>
            </div>
        </div>

        <p class="mt-3 text-sm text-slate-500 text-center">
            Jika memakai HP, izinkan akses kamera. Disarankan kamera depan.
        </p>

        <input type="hidden" name="photo_data" id="photo_data" value="{{ old('photo_data') }}">
    </div>

    {{-- TANDA TANGAN --}}
    <div>
        <label class="block text-sm font-semibold text-slate-800">
            Tanda Tangan <span class="text-red-500">*</span>
        </label>

        <div class="mt-3 rounded-2xl border border-dashed border-slate-300 bg-white p-4">
            <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50/50">
                <div class="relative">
                    <canvas id="signatureCanvas" class="w-full h-40"></canvas>
                    <div id="sigHint"
                         class="pointer-events-none absolute inset-0 flex items-center justify-center text-slate-300">
                        Tanda tangan di sini
                    </div>
                </div>
            </div>

            <div class="mt-3 flex items-center justify-between">
                <button type="button" id="btnClear"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white font-semibold hover:bg-slate-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" viewBox="0 0 24 24" fill="none">
                        <path d="M7 21h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3 15 14 4a2 2 0 0 1 3 0l4 4a2 2 0 0 1 0 3L10 22H6l-3-3Z"
                              stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    Hapus
                </button>

                <div class="text-sm text-slate-500">
                    Tanda tangan dengan jari/mouse
                </div>
            </div>

            <input type="hidden" name="signature_data" id="signature_data" value="{{ old('signature_data') }}">
        </div>
    </div>

    {{-- CAPTCHA SEDERHANA (ANTI SPAM) --}}
<div>
    <label class="block text-sm font-semibold text-slate-800">
        Verifikasi Anti Spam <span class="text-red-500">*</span>
    </label>

    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-3 items-center">
        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
            <div class="text-sm text-slate-600">Jawab pertanyaan berikut:</div>
            <div class="text-lg font-extrabold text-slate-900 mt-1">
                {{ session('captcha_question') }} = ?
            </div>
        </div>
        
        <div>
            <input type="text"
                   name="captcha_answer"
                   value="{{ old('captcha_answer') }}"
                   inputmode="numeric"
                   placeholder="Masukkan jawaban angka"
                   class="w-full rounded-xl border-slate-200 bg-slate-50/60 px-4 py-3
                          focus:border-slate-300 focus:ring-slate-300"
                   required>
            @error('captcha_answer')
                <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <p class="mt-2 text-sm text-slate-500">
        Tujuan verifikasi ini untuk mencegah spam bot.
    </p>
</div>


    {{-- SUBMIT --}}
    <div class="pt-2">
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-3 px-6 py-4 rounded-2xl
                       bg-gradient-to-r from-[#0b4aa6] to-[#0f7a86]
                       text-white text-lg font-extrabold shadow-lg shadow-slate-200/60
                       hover:brightness-110 active:scale-[0.99] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                <path d="M22 2 11 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M22 2 15 22l-4-9-9-4 20-7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            Kirim Data
        </button>
    </div>
</form>

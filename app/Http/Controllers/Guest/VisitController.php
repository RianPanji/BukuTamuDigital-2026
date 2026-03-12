<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visit;
use App\Models\VisitStatusLog;
use App\Notifications\NewVisitSubmitted;
use App\Support\SimpleCaptcha;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VisitController extends Controller
{
    public function create()
    {
        $captcha = SimpleCaptcha::generate();
        session([
            'captcha_question' => $captcha['question'],
            'captcha_answer'   => $captcha['answer'],
        ]);

        return view('guest.visit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_institution' => ['required', 'string', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'guest_address' => ['nullable', 'string', 'max:1000'],
            'purpose' => ['required', 'string', 'max:2000'],
            'photo_data' => ['required', 'string'],
            'signature_data' => ['required', 'string'],
            'captcha_answer' => ['required', 'numeric'],
        ]);

        // captcha check
        $expected = session('captcha_answer');
        if ($expected === null || (int)$validated['captcha_answer'] !== (int)$expected) {
            $captcha = SimpleCaptcha::generate();
            session([
                'captcha_question' => $captcha['question'],
                'captcha_answer'   => $captcha['answer'],
            ]);

            return back()
                ->withErrors(['captcha_answer' => 'Jawaban verifikasi salah. Silakan coba lagi.'])
                ->withInput();
        }

        // validate data url
        if (!Str::startsWith($validated['photo_data'], 'data:image/')) {
            return back()
                ->withErrors(['photo_data' => 'Foto tidak valid. Silakan ambil foto ulang.'])
                ->withInput();
        }

        if (!Str::startsWith($validated['signature_data'], 'data:image/png;base64,')) {
            return back()
                ->withErrors(['signature_data' => 'Tanda tangan tidak valid. Silakan ulangi.'])
                ->withInput();
        }

        // regenerate captcha (one-time)
        $newCaptcha = SimpleCaptcha::generate();
        session([
            'captcha_question' => $newCaptcha['question'],
            'captcha_answer'   => $newCaptcha['answer'],
        ]);

        // ✅ Anti tabrakan: retry kalau ada unique duplicate
        $maxAttempts = 5;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                return DB::transaction(function () use ($validated) {

                    // ✅ ini aman dari duplicate
                    $code = $this->generateVisitCodeAtomic();

                    $photoPath = $this->storeImageFromDataUrl(
                        $validated['photo_data'],
                        "visits/photos/{$code}-photo.jpg"
                    );

                    $signaturePath = $this->storeImageFromDataUrl(
                        $validated['signature_data'],
                        "visits/signatures/{$code}-signature.png"
                    );

                    $visit = Visit::create([
                        'code' => $code,

                        'guest_name' => $validated['guest_name'],
                        'guest_institution' => $validated['guest_institution'],
                        'guest_phone' => $validated['guest_phone'],
                        'guest_email' => $validated['guest_email'] ?? null,
                        'guest_address' => $validated['guest_address'] ?? null,

                        'department_id' => null,
                        'employee_id' => null,

                        'purpose' => $validated['purpose'],

                        'photo_path' => $photoPath,
                        'signature_path' => $signaturePath,

                        'status' => 'diajukan',
                    ]);

                    VisitStatusLog::create([
                        'visit_id' => $visit->id,
                        'from_status' => null,
                        'to_status' => 'diajukan',
                        'changed_by' => null,
                        'note' => 'Pengajuan dibuat oleh tamu (QR Form).',
                    ]);

                    $receivers = User::query()
                        ->whereIn('role', ['petugas', 'super_admin'])
                        ->where('is_active', true)
                        ->get();

                    Notification::send($receivers, new NewVisitSubmitted($visit));

                    return redirect()->route('visit.success', $visit->code);
                });
            } catch (QueryException $e) {
                // MySQL duplicate key code: 1062
                $isDuplicate = (int)($e->errorInfo[1] ?? 0) === 1062;

                if ($isDuplicate && $attempt < $maxAttempts) {
                    // retry generate new sequence
                    continue;
                }

                throw $e;
            }
        }

        // fallback (harusnya tidak sampai sini)
        return back()->withErrors(['error' => 'Gagal menyimpan kunjungan. Silakan coba lagi.']);
    }

    public function success(string $code)
    {
        $visit = Visit::query()
            ->where('code', $code)
            ->with(['department', 'employee'])
            ->firstOrFail();

        return view('guest.visit.success', compact('visit'));
    }

    /**
     * ✅ Generator code yang atomic (aman dari race condition)
     * Format: BT-YYYYMMDD-0001
     */
    private function generateVisitCodeAtomic(): string
    {
        $date = Carbon::now()->format('Y-m-d');
        $dateCompact = Carbon::now()->format('Ymd');

        // MySQL atomic increment per tanggal
        DB::statement(
            "INSERT INTO visit_code_sequences (`date`, `seq`, `created_at`, `updated_at`)
             VALUES (?, 1, NOW(), NOW())
             ON DUPLICATE KEY UPDATE seq = seq + 1, updated_at = NOW()",
            [$date]
        );

        // Get the updated seq
        $seq = DB::table('visit_code_sequences')->where('date', $date)->value('seq');

        $seqFormatted = str_pad((string)$seq, 4, '0', STR_PAD_LEFT);

        return "BT-{$dateCompact}-{$seqFormatted}";
    }

    private function storeImageFromDataUrl(string $dataUrl, string $path): string
    {
        $base64 = Str::after($dataUrl, 'base64,');
        $binary = base64_decode($base64);

        if ($binary === false) {
            throw new \RuntimeException('Gagal decode gambar.');
        }

        Storage::disk('public')->put($path, $binary);
        return $path;
    }
}

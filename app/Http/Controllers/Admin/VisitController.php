<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisitController extends Controller
{
    /**
     * List data kunjungan (semua status)
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $from = $request->query('from');
        $to = $request->query('to');

        $visits = Visit::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('purpose', 'like', "%{$q}%");
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($from, function ($query) use ($from) {
                $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query) use ($to) {
                $query->whereDate('created_at', '<=', $to);
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.visits.index', compact('visits', 'q', 'status', 'from', 'to'));
    }

    /**
     * Detail data kunjungan
     */
    public function show(Visit $visit)
    {
        // kalau model kamu punya relasi department/employee/processor, silakan load:
        $visit->loadMissing(['department', 'employee', 'processor']);

        return view('admin.visits.show', compact('visit'));
    }

    /**
     * ✅ DELETE DATA KUNJUNGAN + hapus file foto & signature
     */
    public function destroy(Visit $visit)
    {
        // Hapus file foto jika ada
        if ($visit->photo_path && Storage::disk('public')->exists($visit->photo_path)) {
            Storage::disk('public')->delete($visit->photo_path);
        }

        // Hapus file tanda tangan jika ada
        if ($visit->signature_path && Storage::disk('public')->exists($visit->signature_path)) {
            Storage::disk('public')->delete($visit->signature_path);
        }

        // Hapus data dari database
        $visit->delete();

        return redirect()
            ->route('admin.visits.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\VisitStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TodayVisitController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $visits = Visit::query()
            ->with(['department', 'employee'])
            ->where('status', 'diterima')
            ->whereDate('processed_at', today()) // diterima hari ini
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%");
                });
            })
            ->latest('processed_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.today.index', compact('visits', 'q'));
    }

    public function show(Visit $visit)
    {
        $visit->load(['department', 'employee']);

        return view('admin.today.show', compact('visit'));
    }

    public function finish(Request $request, Visit $visit)
    {
        if ($visit->status !== 'diterima') {
            return back()->with('error', 'Hanya kunjungan berstatus DITERIMA yang bisa diselesaikan.');
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($visit, $validated) {
            $from = $visit->status;

            $visit->update([
                'status' => 'selesai',
                'admin_note' => $validated['admin_note'] ?? $visit->admin_note,
            ]);

            VisitStatusLog::create([
                'visit_id' => $visit->id,
                'from_status' => $from,
                'to_status' => 'selesai',
                'changed_by' => auth()->id(),
                'note' => $validated['admin_note'] ?? 'Kunjungan diselesaikan oleh admin.',
            ]);
        });

        return redirect()
            ->route('admin.today.index')
            ->with('success', 'Kunjungan ditandai selesai.');
    }
}

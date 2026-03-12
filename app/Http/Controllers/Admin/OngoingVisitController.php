<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\VisitStatusLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OngoingVisitController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $visits = Visit::query()
            ->where('status', 'diterima')
            ->whereNotNull('check_in_at')
            ->whereNull('check_out_at')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%")
                        ->orWhere('purpose', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('check_in_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ongoing.index', compact('visits', 'q'));
    }

    public function show(Visit $visit)
    {
        if ($visit->status !== 'diterima' || !$visit->check_in_at || $visit->check_out_at) {
            return redirect()->route('admin.ongoing.index')
                ->with('error', 'Data ini bukan kunjungan berlangsung.');
        }

        return view('admin.ongoing.show', compact('visit'));
    }

    /**
     * ✅ Update jam masuk / jam keluar manual dari halaman detail
     */
    public function updateTime(Request $request, Visit $visit)
    {
        if ($visit->status !== 'diterima') {
            return back()->with('error', 'Status tidak valid untuk update jam.');
        }

        $data = $request->validate([
            'check_in_at'  => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date'],
        ]);

        // aturan simpel:
        // - check_in_at boleh diubah kapan saja selama status diterima
        // - check_out_at kalau diisi → otomatis selesai
        // - kalau check_out_at kosong → tetap ongoing

        return DB::transaction(function () use ($visit, $data) {
            $oldIn  = $visit->check_in_at;
            $oldOut = $visit->check_out_at;

            $checkIn = !empty($data['check_in_at']) ? Carbon::parse($data['check_in_at']) : $visit->check_in_at;
            $checkOut = !empty($data['check_out_at']) ? Carbon::parse($data['check_out_at']) : null;

            $newStatus = $checkOut ? 'selesai' : 'diterima';

            $visit->update([
                'check_in_at'  => $checkIn,
                'check_out_at' => $checkOut,
                'status'       => $newStatus,
                'finished_at'  => $checkOut ? $checkOut : null,
            ]);

            $noteParts = [];
            if ($oldIn?->format('Y-m-d H:i') !== $checkIn?->format('Y-m-d H:i')) {
                $noteParts[] = 'Jam masuk diubah';
            }
            if (($oldOut?->format('Y-m-d H:i') ?? null) !== ($checkOut?->format('Y-m-d H:i') ?? null)) {
                $noteParts[] = $checkOut ? 'Jam keluar dicatat' : 'Jam keluar dikosongkan';
            }

            VisitStatusLog::create([
                'visit_id'    => $visit->id,
                'from_status' => 'diterima',
                'to_status'   => $newStatus,
                'changed_by'  => auth()->id(),
                'note'        => $noteParts ? implode(', ', $noteParts) : 'Waktu kunjungan diperbarui.',
            ]);

            if ($newStatus === 'selesai') {
                return redirect()
                    ->route('admin.visits.show', $visit)
                    ->with('success', 'Waktu diperbarui dan kunjungan selesai.');
            }

            return back()->with('success', 'Waktu kunjungan berhasil diperbarui.');
        });
    }

    /**
     * ✅ Checkout cepat (button)
     */
    public function checkout(Request $request, Visit $visit)
    {
        if ($visit->status !== 'diterima' || !$visit->check_in_at) {
            return back()->with('error', 'Jam masuk belum ada / status tidak valid.');
        }

        if ($visit->check_out_at) {
            return back()->with('error', 'Jam keluar sudah dicatat.');
        }

        return DB::transaction(function () use ($visit) {
            $visit->update([
                'check_out_at' => now(),
                'finished_at'  => now(),
                'status'       => 'selesai',
            ]);

            VisitStatusLog::create([
                'visit_id' => $visit->id,
                'from_status' => 'diterima',
                'to_status' => 'selesai',
                'changed_by' => auth()->id(),
                'note' => 'Checkout dicatat melalui tombol cepat.',
            ]);

            return redirect()
                ->route('admin.visits.show', $visit)
                ->with('success', 'Jam keluar berhasil dicatat. Kunjungan selesai.');
        });
    }
}

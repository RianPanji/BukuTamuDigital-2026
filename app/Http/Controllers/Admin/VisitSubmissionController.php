<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Visit;
use App\Models\VisitStatusLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitSubmissionController extends Controller
{
    /**
     * List pengajuan masuk (status: diajukan)
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $visits = Visit::query()
            ->with(['department', 'employee'])
            ->where('status', 'diajukan')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.submissions.index', compact('visits', 'q'));
    }

    /**
     * Detail pengajuan + data bidang/pegawai untuk diatur admin
     */
    public function show(Visit $visit)
    {
        $visit->load(['department', 'employee', 'processor']);

        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $employees = Employee::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'department_id', 'name', 'position', 'is_active']);

        return view('admin.submissions.show', compact('visit', 'departments', 'employees'));
    }

    /**
     * ✅ Admin atur bidang & pegawai untuk pengajuan (yang sebelumnya null)
     */
    public function assign(Request $request, Visit $visit)
    {
        // Boleh atur hanya saat status masih diajukan (aman)
        if ($visit->status !== 'diajukan') {
            return back()->with('error', 'Hanya pengajuan berstatus diajukan yang bisa diatur bidang/pegawai.');
        }

        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'employee_id'   => ['nullable', 'exists:employees,id'],
        ]);

        // Validasi tambahan: jika employee dipilih, harus sesuai department
        if (!empty($data['employee_id'])) {
            $emp = Employee::query()->find($data['employee_id']);
            if ($emp && (int)$emp->department_id !== (int)$data['department_id']) {
                return back()
                    ->withErrors(['employee_id' => 'Pegawai yang dipilih tidak sesuai bidang/unit.'])
                    ->withInput();
            }
        }

        $visit->update([
            'department_id' => $data['department_id'],
            'employee_id'   => $data['employee_id'] ?? null,
        ]);

        return back()->with('success', 'Bidang & pegawai berhasil diatur.');
    }

    /**
     * Terima pengajuan -> status: diterima
     * + set JAM MASUK
     *
     * Input (opsional):
     * - processed_at (datetime-local)
     */
    public function accept(Request $request, Visit $visit)
    {
        if ($visit->status !== 'diajukan') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        // ✅ Kalau kamu mau WAJIBIN admin pilih bidang dulu sebelum terima:
        if (!$visit->department_id) {
            return back()->with('error', 'Atur bidang terlebih dahulu sebelum menerima pengajuan.');
        }

        $data = $request->validate([
            'processed_at' => ['nullable', 'date'],
            'admin_note'   => ['nullable', 'string', 'max:1000'],
        ]);

        $checkInAt = !empty($data['processed_at'])
            ? Carbon::parse($data['processed_at'])
            : now();

        DB::transaction(function () use ($visit, $checkInAt, $data) {
            $from = $visit->status;

            $visit->update([
                'status'       => 'diterima',
                'processed_by' => auth()->id(),
                'processed_at' => $checkInAt,

                // kalau kamu pakai check_in_at juga, samakan dengan processed_at
                'check_in_at'  => $checkInAt,

                'admin_note'   => $data['admin_note'] ?? null,
                'finished_at'  => null,
                'check_out_at' => null,
            ]);

            VisitStatusLog::create([
                'visit_id'     => $visit->id,
                'from_status'  => $from,
                'to_status'    => 'diterima',
                'changed_by'   => auth()->id(),
                'note'         => 'Pengajuan diterima oleh petugas. Jam masuk: ' . $checkInAt->format('d/m/Y H:i'),
            ]);
        });

        return redirect()
            ->route('admin.submissions.index')
            ->with('success', 'Pengajuan berhasil diterima dan jam masuk berhasil dicatat.');
    }

    /**
     * Tolak pengajuan -> status: ditolak
     */
    public function reject(Request $request, Visit $visit)
    {
        if ($visit->status !== 'diajukan') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($visit, $data) {
            $from = $visit->status;

            $visit->update([
                'status'       => 'ditolak',
                'processed_by' => auth()->id(),
                'processed_at' => now(),
                'admin_note'   => $data['note'] ?? null,
            ]);

            VisitStatusLog::create([
                'visit_id'     => $visit->id,
                'from_status'  => $from,
                'to_status'    => 'ditolak',
                'changed_by'   => auth()->id(),
                'note'         => $data['note']
                    ? ('Ditolak: ' . $data['note'])
                    : 'Pengajuan ditolak oleh petugas.',
            ]);
        });

        return redirect()
            ->route('admin.submissions.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}

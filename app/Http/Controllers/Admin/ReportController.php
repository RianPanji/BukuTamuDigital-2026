<?php

namespace App\Http\Controllers\Admin;

use App\Exports\VisitsExport;
use App\Http\Controllers\Controller;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default filter: bulan ini
        $from = $request->query('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->query('to', now()->format('Y-m-d'));
        $status = $request->query('status', '');
        $q = $request->query('q', '');

        // Preview ringkas (10 terakhir)
        $preview = $this->baseQuery($from, $to, $status, $q)
            ->latest()
            ->limit(10)
            ->get();

        $total = (clone $this->baseQuery($from, $to, $status, $q))->count();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'status' => $status,
            'q' => $q,
            'preview' => $preview,
            'total' => $total,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $from = $request->query('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->query('to', now()->format('Y-m-d'));
        $status = $request->query('status', '');
        $q = $request->query('q', '');

        $filename = 'laporan-kunjungan-' . Carbon::now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new VisitsExport($from, $to, $status, $q), $filename);
    }

    public function exportPdf(Request $request)
    {
        $from = $request->query('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->query('to', now()->format('Y-m-d'));
        $status = $request->query('status', '');
        $q = $request->query('q', '');

        // PDF biasanya ringkas: batasi max 500 baris biar tidak berat
        $rows = $this->baseQuery($from, $to, $status, $q)
            ->with(['department', 'employee'])
            ->latest()
            ->limit(500)
            ->get();

        $generatedAt = Carbon::now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
            'status' => $status,
            'q' => $q,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-kunjungan-' . Carbon::now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    private function baseQuery(string $from, string $to, string $status, string $q)
    {
        return Visit::query()
            ->with(['department', 'employee'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%");
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to));
    }
}

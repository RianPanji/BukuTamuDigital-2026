<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->resolveDateRange($request);

        // IMPORTANT: selalu spesifik ke visits.created_at supaya tidak ambiguous saat join
        $baseQuery = Visit::query()
            ->when($from, fn($q) => $q->whereDate('visits.created_at', '>=', $from->toDateString()))
            ->when($to, fn($q) => $q->whereDate('visits.created_at', '<=', $to->toDateString()));

        // KPI
        $total = (clone $baseQuery)->count();
        $totalSubmitted = (clone $baseQuery)->where('visits.status', 'diajukan')->count();
        $totalAccepted  = (clone $baseQuery)->where('visits.status', 'diterima')->count();
        $totalRejected  = (clone $baseQuery)->where('visits.status', 'ditolak')->count();
        $totalFinished  = (clone $baseQuery)->where('visits.status', 'selesai')->count();

        $ongoing = (clone $baseQuery)
            ->where('visits.status', 'diterima')
            ->whereNotNull('visits.check_in_at')
            ->whereNull('visits.check_out_at')
            ->count();

        // Chart 1: kunjungan per hari
        $perDay = (clone $baseQuery)
            ->selectRaw('DATE(visits.created_at) as d, COUNT(*) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        $perDayLabels = $perDay->pluck('d')->map(fn($d) => Carbon::parse($d)->format('d M'))->values();
        $perDayValues = $perDay->pluck('total')->values();

        // Chart 2: status
        $byStatus = (clone $baseQuery)
            ->selectRaw('visits.status, COUNT(*) as total')
            ->groupBy('visits.status')
            ->orderBy('visits.status')
            ->get();

        $statusLabels = $byStatus->pluck('status')->map(fn($s) => ucfirst($s))->values();
        $statusValues = $byStatus->pluck('total')->values();

        // Chart 3: per bidang
        $byDepartment = (clone $baseQuery)
            ->leftJoin('departments', 'visits.department_id', '=', 'departments.id')
            ->selectRaw('COALESCE(departments.name, "Belum Diatur") as name, COUNT(visits.id) as total')
            ->groupBy('name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $deptLabels = $byDepartment->pluck('name')->values();
        $deptValues = $byDepartment->pluck('total')->values();

        // Chart 4: jam kunjungan
        $perHour = (clone $baseQuery)
            ->selectRaw('HOUR(COALESCE(visits.check_in_at, visits.processed_at, visits.created_at)) as h, COUNT(*) as total')
            ->groupBy('h')
            ->orderBy('h')
            ->get();

        $hourMap = collect(range(0, 23))->map(function ($h) use ($perHour) {
            $row = $perHour->firstWhere('h', $h);
            return [
                'label' => str_pad((string)$h, 2, '0', STR_PAD_LEFT).':00',
                'value' => $row ? (int)$row->total : 0,
            ];
        });

        $hourLabels = $hourMap->pluck('label')->values();
        $hourValues = $hourMap->pluck('value')->values();

        // Chart 5: Top Pegawai
        $topEmployees = (clone $baseQuery)
            ->leftJoin('employees', 'visits.employee_id', '=', 'employees.id')
            ->selectRaw('COALESCE(employees.name, "Tidak Dipilih") as name, COUNT(visits.id) as total')
            ->groupBy('name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $empLabels = $topEmployees->pluck('name')->values();
        $empValues = $topEmployees->pluck('total')->values();

        // Durasi rata-rata (yang punya check-in/out)
        $avgDurationMinutes = (clone $baseQuery)
            ->whereNotNull('visits.check_in_at')
            ->whereNotNull('visits.check_out_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, visits.check_in_at, visits.check_out_at)) as avg_min')
            ->value('avg_min');

        $avgDurationMinutes = $avgDurationMinutes ? (int) round($avgDurationMinutes) : null;

        return view('admin.statistics.index', [
            'from' => $from?->toDateString(),
            'to'   => $to?->toDateString(),

            'kpi' => [
                'total' => $total,
                'submitted' => $totalSubmitted,
                'accepted'  => $totalAccepted,
                'rejected'  => $totalRejected,
                'finished'  => $totalFinished,
                'ongoing'   => $ongoing,
                'avg_duration_min' => $avgDurationMinutes,
            ],

            'charts' => [
                'perDay' => ['labels' => $perDayLabels, 'values' => $perDayValues],
                'status' => ['labels' => $statusLabels, 'values' => $statusValues],
                'dept'   => ['labels' => $deptLabels, 'values' => $deptValues],
                'hour'   => ['labels' => $hourLabels, 'values' => $hourValues],
                'emp'    => ['labels' => $empLabels, 'values' => $empValues],
            ],

            'tables' => [
                'perDay' => $perDay,
                'byStatus' => $byStatus,
                'byDepartment' => $byDepartment,
                'perHour' => $hourMap,
                'topEmployees' => $topEmployees,
            ],
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$from, $to] = $this->resolveDateRange($request);

        $baseQuery = Visit::query()
            ->when($from, fn($q) => $q->whereDate('visits.created_at', '>=', $from->toDateString()))
            ->when($to, fn($q) => $q->whereDate('visits.created_at', '<=', $to->toDateString()));

        $total = (clone $baseQuery)->count();

        $byStatus = (clone $baseQuery)
            ->selectRaw('visits.status, COUNT(*) as total')
            ->groupBy('visits.status')
            ->orderBy('visits.status')
            ->get();

        $perDay = (clone $baseQuery)
            ->selectRaw('DATE(visits.created_at) as d, COUNT(*) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        $byDepartment = (clone $baseQuery)
            ->leftJoin('departments', 'visits.department_id', '=', 'departments.id')
            ->selectRaw('COALESCE(departments.name, "Belum Diatur") as name, COUNT(visits.id) as total')
            ->groupBy('name')
            ->orderByDesc('total')
            ->get();

        $perHour = (clone $baseQuery)
            ->selectRaw('HOUR(COALESCE(visits.check_in_at, visits.processed_at, visits.created_at)) as h, COUNT(*) as total')
            ->groupBy('h')
            ->orderBy('h')
            ->get();

        $hourMap = collect(range(0, 23))->map(function ($h) use ($perHour) {
            $row = $perHour->firstWhere('h', $h);
            return [
                'label' => str_pad((string)$h, 2, '0', STR_PAD_LEFT).':00',
                'value' => $row ? (int)$row->total : 0,
            ];
        });

        $avgDurationMinutes = (clone $baseQuery)
            ->whereNotNull('visits.check_in_at')
            ->whereNotNull('visits.check_out_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, visits.check_in_at, visits.check_out_at)) as avg_min')
            ->value('avg_min');

        $avgDurationMinutes = $avgDurationMinutes ? (int) round($avgDurationMinutes) : null;

        $pdf = Pdf::loadView('admin.statistics.pdf', [
            'from' => $from?->toDateString(),
            'to'   => $to?->toDateString(),
            'total' => $total,
            'byStatus' => $byStatus,
            'perDay' => $perDay,
            'byDepartment' => $byDepartment,
            'perHour' => $hourMap,
            'avgDurationMin' => $avgDurationMinutes,
        ])->setPaper('a4', 'portrait');

        $filename = 'statistik-buku-tamu'
            .($from ? '-from-'.$from->toDateString() : '')
            .($to ? '-to-'.$to->toDateString() : '')
            .'.pdf';

        return $pdf->download($filename);
    }

    private function resolveDateRange(Request $request): array
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $fromDate = $from ? Carbon::parse($from)->startOfDay() : Carbon::now()->subDays(13)->startOfDay();
        $toDate   = $to   ? Carbon::parse($to)->endOfDay()     : Carbon::now()->endOfDay();

        if ($fromDate->greaterThan($toDate)) {
            [$fromDate, $toDate] = [$toDate->startOfDay(), $fromDate->endOfDay()];
        }

        return [$fromDate, $toDate];
    }
}

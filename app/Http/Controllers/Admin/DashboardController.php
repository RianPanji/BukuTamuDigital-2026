<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // COUNT BOX
        $todayCount = Visit::query()
            ->whereDate('created_at', $today)
            ->count();

        $monthCount = Visit::query()
            ->whereDate('created_at', '>=', $startOfMonth)
            ->count();

        $pendingCount = Visit::query()
            ->where('status', 'diajukan')
            ->count();

        $totalCount = Visit::query()->count();

        /**
         * LINE CHART: Last 7 Days (jumlah kunjungan per hari)
         */
        $days = collect(range(6, 0))->map(function ($i) {
            return Carbon::today()->subDays($i);
        });

        $trendRaw = Visit::query()
            ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
            ->whereDate('created_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('d')
            ->pluck('total', 'd'); // key = date string

        $trendLabels = $days->map(fn ($d) => $d->format('D'))->toArray(); // Mon Tue Wed ...
        $trendValues = $days->map(function ($d) use ($trendRaw) {
            $key = $d->toDateString();
            return (int) ($trendRaw[$key] ?? 0);
        })->toArray();

        /**
         * DOUGHNUT CHART: status distribution bulan ini
         */
        $statusRaw = Visit::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereDate('created_at', '>=', $startOfMonth)
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'diterima' => (int) ($statusRaw['diterima'] ?? 0),
            'diajukan' => (int) ($statusRaw['diajukan'] ?? 0),
            'ditolak'  => (int) ($statusRaw['ditolak'] ?? 0),
        ];

        /**
         * Latest Guests (limit 8)
         */
        $latestVisits = Visit::query()
            ->orderByDesc('created_at')
            ->limit(8)
            ->get([
                'id', 'guest_name', 'guest_institution', 'status', 'created_at'
            ]);

        return view('admin.dashboard.index', compact(
            'todayCount',
            'monthCount',
            'pendingCount',
            'totalCount',
            'trendLabels',
            'trendValues',
            'statusCounts',
            'latestVisits'
        ));
    }
}

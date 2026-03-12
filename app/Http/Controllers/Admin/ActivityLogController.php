<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VisitStatusLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q', '');
        $action = $request->query('action', ''); // diajukan/diterima/ditolak
        $userId = $request->query('user_id', '');
        $from = $request->query('from', '');
        $to = $request->query('to', '');

        $logs = VisitStatusLog::query()
            ->with(['visit', 'user'])
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('visit', function ($v) use ($q) {
                    $v->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%");
                });
            })
            ->when($action !== '', function ($query) use ($action) {
                // filter berdasarkan to_status
                $query->where('to_status', $action);
            })
            ->when($userId !== '', function ($query) use ($userId) {
                $query->where('changed_by', $userId);
            })
            ->when($from !== '', function ($query) use ($from) {
                $query->whereDate('created_at', '>=', $from);
            })
            ->when($to !== '', function ($query) use ($to) {
                $query->whereDate('created_at', '<=', $to);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $users = User::query()
            ->whereIn('role', ['petugas', 'super_admin'])
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view('admin.activity_logs.index', compact('logs', 'users', 'q', 'action', 'userId', 'from', 'to'));
    }
}

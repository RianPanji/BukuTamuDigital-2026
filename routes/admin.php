<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VisitSubmissionController;
use App\Http\Controllers\Admin\VisitController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OngoingVisitController;

Route::middleware(['auth', 'role:petugas,super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // =========================
        // DASHBOARD
        // =========================
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // =========================
        // PENGAJUAN MASUK
        // =========================
        Route::get('/pengajuan', [VisitSubmissionController::class, 'index'])
            ->name('submissions.index');

        Route::get('/pengajuan/{visit}', [VisitSubmissionController::class, 'show'])
            ->name('submissions.show');

        Route::post('/pengajuan/{visit}/assign', [VisitSubmissionController::class, 'assign'])
            ->name('submissions.assign');

        Route::post('/pengajuan/{visit}/terima', [VisitSubmissionController::class, 'accept'])
            ->name('submissions.accept');

        Route::post('/pengajuan/{visit}/tolak', [VisitSubmissionController::class, 'reject'])
            ->name('submissions.reject');

        // =========================
        // KUNJUNGAN BERLANGSUNG
        // =========================
        Route::get('/kunjungan-berlangsung', [OngoingVisitController::class, 'index'])
            ->name('ongoing.index');

        Route::get('/kunjungan-berlangsung/{visit}', [OngoingVisitController::class, 'show'])
            ->name('ongoing.show');

        Route::post('/kunjungan-berlangsung/{visit}/checkout', [OngoingVisitController::class, 'checkout'])
            ->name('ongoing.checkout');

        Route::post('/kunjungan-berlangsung/{visit}/update-time', [OngoingVisitController::class, 'updateTime'])
            ->name('ongoing.updateTime');

        // =========================
        // DATA KUNJUNGAN
        // =========================
        Route::get('/kunjungan', [VisitController::class, 'index'])
            ->name('visits.index');

        Route::get('/kunjungan/{visit}', [VisitController::class, 'show'])
            ->name('visits.show');

        Route::delete('/kunjungan/{visit}', [VisitController::class, 'destroy'])
            ->name('visits.destroy');

        // =========================
        // STATISTIK & LAPORAN
        // =========================
        Route::get('/statistik', [StatisticsController::class, 'index'])
            ->name('statistics.index');

        Route::get('/statistik/pdf', [StatisticsController::class, 'exportPdf'])
            ->name('statistics.pdf');

        Route::get('/laporan', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/laporan/export', [ReportController::class, 'exportExcel'])
            ->name('reports.export.excel');

        Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.export.pdf');

        // =========================
        // NOTIFIKASI
        // =========================
        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
            ->name('notifications.readAll');

        Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])
            ->name('notifications.open');

        Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
            ->name('notifications.read');

        // =========================
        // KHUSUS SUPER ADMIN
        // =========================
        Route::middleware('role:super_admin')->group(function () {
            
            Route::put('users/{user}/toggle', [UserController::class, 'toggle'])
        ->name('users.toggle');


            // ✅ BIDANG: biarin resource (route name admin.bidang.*)
            Route::resource('bidang', DepartmentController::class)->except('show');

            // ✅ USERS: biarin resource (route name admin.users.*)
            Route::resource('users', UserController::class)->except('show');

            // ✅ PEGAWAI: URL tetap /pegawai, tapi name jadi admin.employees.*
            Route::get('/pegawai', [EmployeeController::class, 'index'])->name('employees.index');
            Route::get('/pegawai/create', [EmployeeController::class, 'create'])->name('employees.create');
            Route::post('/pegawai', [EmployeeController::class, 'store'])->name('employees.store');
            Route::get('/pegawai/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
            Route::put('/pegawai/{employee}', [EmployeeController::class, 'update'])->name('employees.update');

            // ✅ toggle aktif/nonaktif (kamu pakai di blade)
            Route::put('/pegawai/{employee}/toggle', [EmployeeController::class, 'toggle'])->name('employees.toggle');
            Route::put('/bidang/{bidang}/toggle', [DepartmentController::class, 'toggle'])
            ->name('bidang.toggle');


            // (opsional) kalau kamu punya delete pegawai
            Route::delete('/pegawai/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

            Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])
                ->name('activity-logs.index');

            Route::get('/pengaturan', [SettingController::class, 'edit'])
                ->name('settings.edit');

            Route::put('/pengaturan', [SettingController::class, 'update'])
                ->name('settings.update');
        });
    });

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guest\VisitController;

Route::get('/visit', [VisitController::class, 'create'])->name('visit.create');
Route::post('/visit', [VisitController::class, 'store'])->name('visit.store');

// ✅ ubah jadi pakai parameter code di URL
Route::get('/visit/success/{code}', [VisitController::class, 'success'])->name('visit.success');

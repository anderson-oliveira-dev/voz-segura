<?php

use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [ReportController::class, 'categories']);
Route::post('/reports',    [ReportController::class, 'store']);
Route::get('/reports/{report}', [ReportController::class, 'show']);
Route::get('/reports/{report}/pdf', [ReportController::class, 'pdf']);

Route::middleware('admin.basic')
    ->prefix('admin')
    ->group(function () {
        Route::get('/reports', [AdminReportController::class, 'index']);
        Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus']);
        Route::get('/reports/{report}/pdf', [AdminReportController::class, 'pdf']);
    });
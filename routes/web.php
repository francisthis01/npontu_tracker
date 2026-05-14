<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [ActivityController::class, 'dashboard'])->name('dashboard');

    // Profile (required by Breeze navigation)
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    // Activities
    Route::resource('activities', ActivityController::class);

    // Activity Logs
    Route::resource('activity-logs', ActivityLogController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/team', [UserController::class, 'index'])->name('team.index');
});

require __DIR__.'/auth.php';
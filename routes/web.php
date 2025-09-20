<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;  // ← baru
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PerformanceRatingController;
use App\Http\Controllers\PerformanceApprovalController;
use App\Http\Controllers\PerformanceReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;

Route::get('/', function () {
    return view('welcome');
});

// semua route login/register, dll.
require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {
    // Dashboard tunggal, yang akan memilih view HRD atau Direktur
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware([
        'auth',
        // langsung panggil class CheckRole dengan parameter "HRD"
        CheckRole::class . ':HRD',
    ])->group(function () {
        Route::resource('divisions', DivisionController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('competencies', CompetencyController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('performance-ratings', PerformanceRatingController::class);
        Route::resource('users', UserController::class);
        Route::get(
            'performance-ratings/{performanceRating}/print',
            [PerformanceRatingController::class, 'print']
        )
            ->name('performance-ratings.print');
    });

    Route::middleware(['auth', CheckRole::class . ':Direktur'])->group(function () {
        // Daftar penilaian menunggu approval
        Route::get('approvals', [PerformanceApprovalController::class, 'index'])
            ->name('performance-ratings.approve-list');

        // Endpoint proses approve
        Route::patch('performance-ratings/{performanceRating}/approve', [PerformanceApprovalController::class, 'approve'])
            ->name('performance-ratings.approve');

        Route::get('report', [PerformanceReportController::class, 'index'])
            ->name('performance-ratings.report');
        Route::get('report/print', [PerformanceReportController::class, 'print'])
            ->name('performance-ratings.report-print');
    });


    // sementara comment out resource yang belum ada
    // Route::middleware('role:HRD')->group(...);
    // Route::middleware('role:Direktur')->group(...);
});

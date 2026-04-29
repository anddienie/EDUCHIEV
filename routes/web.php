<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\AchievementController;
use App\Http\Controllers\Student\LeaderboardController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\StudentDataController;
use App\Http\Controllers\Admin\WeightSettingsController;
use App\Http\Controllers\LandingController;

// Landing & Auth Routes (Public)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/forgot-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendReset'])->name('password.email');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Student Routes (Protected)
Route::middleware('auth:student')->prefix('siswa')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/upload-prestasi', [AchievementController::class, 'create'])->name('student.achievement.create');
    Route::post('/upload-prestasi', [AchievementController::class, 'store'])->name('student.achievement.store');
    Route::get('/riwayat-prestasi', [AchievementController::class, 'history'])->name('student.achievement.history');
    Route::get('/riwayat-prestasi/{id}', [AchievementController::class, 'detail'])->name('student.achievement.detail');
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('student.leaderboard');
    Route::get('/leaderboard/kategori/{category}', [LeaderboardController::class, 'byCategory'])->name('student.leaderboard.category');
    Route::get('/profil', [ProfileController::class, 'index'])->name('student.profile');
    Route::get('/profil/{nisn}', [ProfileController::class, 'show'])->name('student.profile.view');
});

// Admin Routes (Protected)
Route::middleware('auth:admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/verifikasi-prestasi', [VerificationController::class, 'index'])->name('admin.verification.index');
    Route::get('/verifikasi-prestasi/{id}', [VerificationController::class, 'detail'])->name('admin.verification.detail');
    Route::post('/verifikasi-prestasi/{id}/approve', [VerificationController::class, 'approve'])->name('admin.verification.approve');
    Route::post('/verifikasi-prestasi/{id}/reject', [VerificationController::class, 'reject'])->name('admin.verification.reject');
    Route::get('/data-siswa', [StudentDataController::class, 'index'])->name('admin.student-data.index');
    Route::get('/data-siswa/{nisn}', [StudentDataController::class, 'detail'])->name('admin.student-data.detail');
    Route::get('/pengaturan-bobot', [WeightSettingsController::class, 'index'])->name('admin.weight-settings.index');
    Route::post('/pengaturan-bobot', [WeightSettingsController::class, 'update'])->name('admin.weight-settings.update');
});

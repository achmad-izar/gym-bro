<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\AiCoachController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\GymCheckInController;
use App\Http\Controllers\Member\StatusAntreanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Landing Page Utama
Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// 1. RUTE KHUSUS MEMBER (Wajib Login)
// ==========================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');

    Route::get('/member/status-antrean', [StatusAntreanController::class, 'index'])->name('status.antrean');
    Route::post('/member/status-antrean', [StatusAntreanController::class, 'store'])->name('member.queue.store');
    Route::delete('/member/status-antrean/{queueTicket}', [StatusAntreanController::class, 'destroy'])
        ->name('member.queue.destroy');
    Route::post('/member/check-in', [GymCheckInController::class, 'store'])->name('member.check-ins.store');
    Route::delete('/member/check-in', [GymCheckInController::class, 'destroy'])->name('member.check-ins.destroy');

    Route::get('/member/ai-coach', [AiCoachController::class, 'index'])->name('member.ai');
    Route::post('/member/ai-coach/ask', [AiCoachController::class, 'ask'])
        ->middleware('throttle:10,1')
        ->name('member.ai.ask');

    // Ubah penamaan route profil menjadi 'member.profile'
    Route::get('/member/profil-saya', [ProfileController::class, 'edit'])->name('member.profile');
    Route::patch('/member/profil-saya', [ProfileController::class, 'update'])->name('member.profile.update');
    Route::delete('/member/profil-saya', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 2. RUTE KHUSUS ADMIN (Wajib Login & Role Admin)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::patch('/members/{user}/activate', [MemberController::class, 'activate'])->name('members.activate');
    Route::patch('/members/{user}/deactivate', [MemberController::class, 'deactivate'])->name('members.deactivate');
});

// Rute Login Alternatif Admin
Route::get('/admin/secure-login', function () {
    return view('admin.login');
})->middleware('guest')->name('admin.login');

require __DIR__.'/auth.php';
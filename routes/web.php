<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\PelaporController;
use App\Http\Controllers\Web\TeknisiController;
use App\Http\Controllers\Web\TicketController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/app', [HomeController::class, 'index'])->name('app.home');

    Route::prefix('app/aduan')->name('pelapor.')->middleware('role:PELAPOR')->group(function (): void {
        Route::get('/buat', [PelaporController::class, 'create'])->name('create');
        Route::post('/', [PelaporController::class, 'store'])->name('store');
        Route::get('/aktif', [PelaporController::class, 'active'])->name('active');
        Route::get('/riwayat', [PelaporController::class, 'history'])->name('history');
    });

    Route::prefix('app/teknisi')->name('teknisi.')->middleware('role:TEKNISI')->group(function (): void {
        Route::get('/antrean', [TeknisiController::class, 'queue'])->name('queue');
        Route::get('/overdue', [TeknisiController::class, 'overdue'])->name('overdue');
        Route::get('/riwayat', [TeknisiController::class, 'history'])->name('history');
    });

    Route::prefix('app/admin')->name('admin.')->middleware('role:ADMIN')->group(function (): void {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/tiket', [AdminController::class, 'tickets'])->name('tickets');
        Route::get('/kinerja', [AdminController::class, 'performance'])->name('performance');
        Route::get('/audit', [AdminController::class, 'audit'])->name('audit');
        Route::get('/teknisi', [AdminController::class, 'technicians'])->name('technicians');
        Route::post('/teknisi', [AdminController::class, 'storeTechnician'])->name('technicians.store');
        Route::get('/tiket/{ticket}/assign', [AdminController::class, 'assignForm'])->name('assign-form');
    });

    Route::get('/app/tiket/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/app/tiket/{ticket}/komentar', [TicketController::class, 'comment'])->name('tickets.comment');
    Route::patch('/app/tiket/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->middleware('role:TEKNISI,ADMIN')
        ->name('tickets.status');
});

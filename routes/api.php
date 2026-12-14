<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketCommentController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', fn (Request $request) => response()->json([
        'success' => true,
        'message' => 'Profil pengguna berhasil diambil.',
        'data' => new UserResource($request->user()),
    ]));

    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);
    Route::post('/tickets', [TicketController::class, 'store'])->middleware('role:PELAPOR');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->middleware('role:TEKNISI,ADMIN');
    Route::post('/tickets/{ticket}/comments', [TicketCommentController::class, 'store']);

    Route::prefix('admin')->middleware('role:ADMIN')->group(function (): void {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/audit-trail', [AdminController::class, 'auditTrail']);
        Route::get('/technicians/performance', [AdminController::class, 'techniciansPerformance']);
        Route::get('/technicians', [AdminController::class, 'technicians']);
        Route::post('/technicians', [AdminController::class, 'storeTechnician']);
    });
});

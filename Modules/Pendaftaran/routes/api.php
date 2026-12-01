<?php

use Illuminate\Support\Facades\Route;
use Modules\Pendaftaran\Http\Controllers\Api\AuthController;
use Modules\Pendaftaran\Http\Controllers\Api\PengajuanController;
use Modules\Pendaftaran\Http\Controllers\Api\PilihanProdiController;

Route::prefix('pendaftaran')->name('pendaftaran.')->group(function (): void {
    Route::middleware('throttle:10,1')->group(function (): void {
        Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::apiResource('pilihan-prodi', PilihanProdiController::class)->parameters(['pilihan-prodi' => 'pilihan']);
        Route::apiResource('pengajuan', PengajuanController::class);
        Route::get('pengajuan/{pengajuan}/berkas', [PengajuanController::class, 'berkas'])->name('pengajuan.berkas');
    });
});

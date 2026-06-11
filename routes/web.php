<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TargetImpianController;
use App\Http\Controllers\LoginController;

// Route Login & Utama
Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Group Route yang Wajib Auth
Route::middleware(['auth'])->group(function () {
    
    // Halaman Dashboard
    Route::get('/dashboard', [RekeningController::class, 'dashboard'])->name('dashboard');

    // Menu Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    
    // KUNCI UTAMA: Named route untuk handle form submit
    Route::post('/transaksi/simpan', [TransaksiController::class, 'simpan'])->name('transaksi.simpan');

    // Target Impian CRUD
    Route::get('/target-impian', [TargetImpianController::class, 'index']);
    Route::post('/target-impian/simpan', [TargetImpianController::class, 'simpan']);
    Route::put('/target-impian/update/{id}', [TargetImpianController::class, 'update']);
    Route::delete('/target-impian/hapus/{id}', [TargetImpianController::class, 'hapus']);
});
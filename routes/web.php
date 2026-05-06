<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware(['auth', 'verified'])->group(function () {

    // Semua rute di dalam blok ini otomatis dijaga oleh satpam 'auth' & 'verified'

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/riwayat', [DashboardController::class, 'riwayat'])->name('riwayat');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

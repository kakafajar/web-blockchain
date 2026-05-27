<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard untuk list karya HKI
    Route::get('/dashboard', [KaryaController::class, 'index'])->name('dashboard');
    
    // Pendaftaran Karya HKI baru
    Route::get('/karya/create', [KaryaController::class, 'create'])->name('karya.create');
    Route::post('/karya/store', [KaryaController::class, 'store'])->name('karya.store');
    
    // Minting Token HKI ke Blockchain
    Route::get('/karya/{id}/mint', [KaryaController::class, 'mint'])->name('karya.mint');
    Route::post('/karya/{id}/mint', [KaryaController::class, 'processMint'])->name('karya.process_mint');
    Route::post('/karya/{id}/buy-license', [KaryaController::class, 'buyLicense'])->name('karya.buy_license');

    // Pengaturan Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

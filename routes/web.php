<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'welcome'])->name('welcome');

Route::get('dashboard', [ProdukController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// resource form (sudah otomatis bikin index, create, store, edit, dll)


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('form', FormController::class);

    // resource produk
    Route::resource('produk', ProdukController::class);
});

require __DIR__ . '/auth.php';

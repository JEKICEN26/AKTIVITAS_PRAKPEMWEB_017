<?php

use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

// Pastikan ada bagian ->name('...') di setiap baris
Route::get('/', [CarController::class, 'index'])->name('cars.index');
Route::get('/add', [CarController::class, 'create'])->name('cars.create'); // Baris ini yang menyebabkan error jika namanya kurang
Route::post('/store', [CarController::class, 'store'])->name('cars.store');
Route::delete('/delete/{car}', [CarController::class, 'destroy'])->name('cars.destroy');

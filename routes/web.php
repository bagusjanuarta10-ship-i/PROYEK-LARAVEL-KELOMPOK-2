<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GusnanController;
use App\Http\Controllers\BagusController;
use App\Http\Controllers\WisnuController;
use App\Http\Controllers\GusadeController;

Route::get('/', function () {
    return view('welcome');
});

// Route CRUD Halaman Bagus Januarta
Route::get('/bagus', [BagusController::class, 'index'])->name('bagus.index');
Route::post('/bagus/notes', [BagusController::class, 'store'])->name('bagus.store');
Route::put('/bagus/notes/{note}', [BagusController::class, 'update'])->name('bagus.update');
Route::delete('/bagus/notes/{note}', [BagusController::class, 'destroy'])->name('bagus.destroy');

// Route Anggota Kelompok Lain
Route::get('/wisnu', [WisnuController::class, 'index'])->name('wisnu.index');
Route::get('/gusnan', [GusnanController::class, 'index'])->name('gusnan.index');
Route::get('/gusade', [GusadeController::class, 'index'])->name('gusade.index');
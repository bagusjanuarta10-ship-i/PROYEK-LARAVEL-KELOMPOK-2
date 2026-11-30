<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GusnanController;
use App\Http\Controllers\BagusController;
use App\Http\Controllers\WisnuController;
use App\Http\Controllers\GusadeController;
use App\Http\Controllers\AnandaController;

Route::get('/', function () {
    return view('welcome');
});

// Route CRUD Halaman Bagus Januarta
Route::get('/bagus', [BagusController::class, 'index'])->name('bagus.index');
Route::post('/bagus/notes', [BagusController::class, 'store'])->name('bagus.store');
Route::put('/bagus/notes/{note}', [BagusController::class, 'update'])->name('bagus.update');
Route::delete('/bagus/notes/{note}', [BagusController::class, 'destroy'])->name('bagus.destroy');

// Route CRUD Tugas Kuliah I Putu Agus Ananda Guna Prasetya
Route::get('/ananda', [AnandaController::class, 'index'])->name('ananda.index');
Route::post('/ananda/tasks', [AnandaController::class, 'store'])->name('ananda.store');
Route::get('/ananda/tasks/{task}/edit', [AnandaController::class, 'edit'])->name('ananda.edit');
Route::put('/ananda/tasks/{task}', [AnandaController::class, 'update'])->name('ananda.update');
Route::delete('/ananda/tasks/{task}', [AnandaController::class, 'destroy'])->name('ananda.destroy');


// Route CRUD Halaman Wisnu
Route::get('/wisnu', [WisnuController::class, 'index'])->name('wisnu.index');
Route::post('/wisnu/quotes', [WisnuController::class, 'store'])->name('wisnu.store');
Route::put('/wisnu/quotes/{quote}', [WisnuController::class, 'update'])->name('wisnu.update');
Route::delete('/wisnu/quotes/{quote}', [WisnuController::class, 'destroy'])->name('wisnu.destroy');

// Route CRUD Halaman Gusade
Route::get('/gusade', [GusadeController::class, 'index'])->name('gusade.index');
Route::post('/gusade', [GusadeController::class, 'store'])->name('gusade.store');
Route::put('/gusade/{id}', [GusadeController::class, 'update'])->name('gusade.update');
Route::delete('/gusade/{id}', [GusadeController::class, 'destroy'])->name('gusade.destroy');
// Route Anggota Kelompok Lain
Route::get('/gusnan', [GusnanController::class, 'index'])->name('gusnan.index');
Route::get('/gusade', [GusadeController::class, 'index'])->name('gusade.index');
<?php
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatkulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/matkul', [MatkulController::class, 'index'])->name('matkul.index');

// Route untuk fitur Tambah Data (Create)
Route::get('/matkul/create', [MatkulController::class, 'create'])->name('matkul.create');
Route::post('/matkul', [MatkulController::class, 'store'])->name('matkul.store');

// Route untuk fitur Edit Data (Update)
Route::get('/matkul/{id}/edit', [MatkulController::class, 'edit'])->name('matkul.edit');
Route::put('/matkul/{id}', [MatkulController::class, 'update'])->name('matkul.update');

// Route untuk fitur Hapus Data (Delete)
Route::delete('/matkul/{id}', [MatkulController::class, 'destroy'])->name('matkul.destroy');

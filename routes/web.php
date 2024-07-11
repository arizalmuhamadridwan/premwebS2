<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\KabkotaController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\Kategori_umkmController;
use App\Http\Controllers\ProvinsiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::get('/admin', [AdminController::class,'index']);

Route::get('/kabkota', [KabkotaController::class,'index']);
Route::post('/kabkota/store', [KabkotaController::class,'store']);
Route::get('/kabkota/delete/{id}', [KabkotaController::class,'destroy']);
Route::get('/kabkota/detail/{id}', [KabkotaController::class,'show']);
Route::get('/kabkota/edit/{id}', [KabkotaController::class,'edit']);
Route::post('/kabkota/update/{id}', [KabkotaController::class,'update']);


Route::get('/pembina', [PembinaController::class,'index']);
Route::post('/pembina/store', [PembinaController::class,'store']);
Route::get('/pembina/delete/{id}', [PembinaController::class,'destroy']);
Route::get('/pembina/detail/{id}', [PembinaController::class,'show']);
Route::get('/pembina/edit/{id}', [PembinaController::class,'edit']);
Route::post('/pembina/update/{id}', [PembinaController::class,'update']);

Route::get('/umkm', [UmkmController::class,'index']);
Route::post('/umkm/store', [UmkmController::class,'store']);
Route::get('/umkm/delete/{id}', [UmkmController::class,'destroy']);
Route::get('/umkm/detail/{id}', [UmkmController::class,'show']);
Route::get('/umkm/edit/{id}', [UmkmController::class,'edit']);
Route::post('/umkm/update/{id}', [UmkmController::class,'update']);

Route::get('/provinsi', [ProvinsiController::class,'index']);
Route::post('/provinsi/store', [ProvinsiController::class,'store']);
Route::get('/provinsi/delete/{id}', [ProvinsiController::class,'destroy']);
Route::get('/provinsi/edit/{id}', [ProvinsiController::class,'edit']);
Route::post('/provinsi/update/{id}', [ProvinsiController::class,'update']);

Route::get('/kategori_umkm', [Kategori_umkmController::class,'index']);
Route::post('/kategori_umkm/store', [Kategori_umkmController::class,'store']);
Route::get('/kategori_umkm/delete/{id}', [Kategori_umkmController::class,'destroy']);
Route::get('/kategori_umkm/edit/{id}', [Kategori_umkmController::class,'edit']);
Route::post('/kategori_umkm/update/{id}', [Kategori_umkmController::class,'update']);
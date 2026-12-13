<?php

use App\Http\Controllers\Api\InventarisApiController;
use Illuminate\Support\Facades\Route;

// REST API Pengelolaan Data Barang (CRUD: Tampil, Tambah, Update, Hapus)
Route::get('/barang', [InventarisApiController::class, 'indexBarang']);
Route::get('/barang/{id}', [InventarisApiController::class, 'showBarang']);
Route::post('/barang', [InventarisApiController::class, 'storeBarang']);
Route::put('/barang/{id}', [InventarisApiController::class, 'updateBarang']);
Route::delete('/barang/{id}', [InventarisApiController::class, 'destroyBarang']);

// REST API Pengelolaan Data Peminjaman (CRUD: Tampil, Tambah, Update, Hapus)
Route::get('/peminjaman', [InventarisApiController::class, 'indexPeminjaman']);
Route::post('/peminjaman', [InventarisApiController::class, 'storePeminjaman']);
Route::match(['put', 'patch'], '/peminjaman/{id}', [InventarisApiController::class, 'updatePeminjaman']);
Route::delete('/peminjaman/{id}', [InventarisApiController::class, 'destroyPeminjaman']);
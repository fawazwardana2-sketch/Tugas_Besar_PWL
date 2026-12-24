<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/foto/{file}', fn (string $file) => Storage::disk('public')->response('items/'.$file))->where('file', '[a-zA-Z0-9]+\.(jpg|png|jpeg|webp)')->name('photo');
Route::middleware('auth')->group(function () {
    Route::get('/ketersediaan', [PeminjamanController::class, 'availability'])->name('availability');
    Route::get('/kalender', [ActivityController::class, 'calendar'])->name('calendar');
    Route::get('/notifikasi', [ActivityController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi', [ActivityController::class, 'markRead'])->name('notifications.read');
    Route::middleware('can:admin')->group(function () {
        Route::get('/laporan', [ActivityController::class, 'report'])->name('report');
        Route::get('/kategori', [InventoryController::class, 'index'])->name('categories');
        Route::post('/kategori', [InventoryController::class, 'save'])->name('categories.store');
        Route::put('/kategori/{category}', [InventoryController::class, 'save'])->name('categories.update');
        Route::delete('/kategori/{category}', [InventoryController::class, 'delete'])->name('categories.delete');
        Route::post('/pemulihan/{item}', [InventoryController::class, 'restore'])->name('restore');
    });
});

// Katalog Publik (Landing Page)
Route::get('/', [KatalogController::class, 'index'])->name('katalog');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// About Us (Publik)
Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman yang memerlukan login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Routes Barang (Items)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    // Routes Peminjaman (urutan penting: /create sebelum /{peminjaman})
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::patch('/peminjaman/{peminjaman}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.status');
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

    // Routes Pengguna (Admin Only)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

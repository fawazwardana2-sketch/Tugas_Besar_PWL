<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan otomatis sesuai status login dan role
Route::get('/', function () {
    if (auth()->check()) {
        return strtolower(auth()->user()->role ?? '') === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Rute untuk pengguna yang belum login (Guest)
Route::middleware('guest')->group(function () {
    // Login & Register khusus Peminjam
    Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'loginUser'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Login khusus Admin
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login.submit');
});

// Rute untuk pengguna yang sudah login (Auth)
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // ==================== AREA PEMINJAM ====================
    Route::get('/dashboard', [PeminjamanController::class, 'dashboard'])->name('dashboard');
    Route::get('/peminjaman', [PeminjamanController::class, 'peminjaman'])->name('peminjaman');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'cancel'])->name('peminjaman.cancel');

    // ==================== AREA ADMIN (CRUD) ====================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // CRUD Inventaris Barang
        Route::get('/barang', [AdminController::class, 'barang'])->name('barang');
        Route::post('/barang', [AdminController::class, 'storeBarang'])->name('barang.store');
        Route::put('/barang/{id}', [AdminController::class, 'updateBarang'])->name('barang.update');
        Route::delete('/barang/{id}', [AdminController::class, 'destroyBarang'])->name('barang.destroy');

        // CRUD Transaksi Peminjaman
        Route::get('/peminjaman', [AdminController::class, 'peminjaman'])->name('peminjaman');
        Route::post('/peminjaman', [AdminController::class, 'storePeminjaman'])->name('peminjaman.store');
        Route::patch('/peminjaman/{id}/status', [AdminController::class, 'updateStatus'])->name('peminjaman.status');
        Route::delete('/peminjaman/{id}', [AdminController::class, 'destroyPeminjaman'])->name('peminjaman.destroy');
    });

    // ==================== HALAMAN UMUM ====================
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/about', function () {
        return view('pages.about');
    })->name('about');

    // Alias rute cadangan
    Route::redirect('/pengaturan', '/profile')->name('pengaturan');
});
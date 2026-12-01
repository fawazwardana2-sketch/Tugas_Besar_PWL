<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
Route::view('/peminjaman', 'pages.peminjaman')->name('peminjaman');
Route::view('/profile', 'pages.profile')->name('profile');
Route::view('/about', 'pages.about')->name('about');
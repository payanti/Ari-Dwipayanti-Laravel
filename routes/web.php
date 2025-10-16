<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Tentang
Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman Daftar Buku
Route::get('/books', function () {
    return view('books');
})->name('books.index');

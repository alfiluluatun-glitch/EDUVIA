<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// CRUD siswa (index, create, store, show, edit, update, destroy)
Route::resource('siswa', SiswaController::class);
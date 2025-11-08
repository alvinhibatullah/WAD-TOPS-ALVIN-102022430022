<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KucingController;
# 1. Import controller agar bisa digunakan

# 2. Buatlah Route untuk menampilkan daftar kucing
# 3. Buatlah Route untuk menampilkan detail satu kucing
Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/kucing', [KucingController::class, 'index']);

    Route::get('/kucing/{id}', [KucingController::class, 'show']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AudioController;

// Jalur untuk menampilkan halaman web
Route::get('/', [AudioController::class, 'index']);

// Jalur untuk menerima file audio dari JavaScript
Route::post('/upload-audio', [AudioController::class, 'upload']);

<?php

use App\Http\Controllers\ReadingController;
use Illuminate\Support\Facades\Route;

// один маршрут обробляє GET для перегляду та POST для збереження
Route::match(['get', 'post'], '/', ReadingController::class)->name('reading');

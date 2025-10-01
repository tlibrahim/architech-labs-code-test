<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasketController;

Route::get('/', function () {
    return view('welcome');
});

// API routes with proper middleware
Route::prefix('api')->group(function () {
    Route::get('/basket/total', [BasketController::class, 'total']);
});


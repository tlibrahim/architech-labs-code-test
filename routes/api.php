<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasketController;

Route::middleware('api')->group(function () {
    Route::get('/basket/total', [BasketController::class, 'total']);
});





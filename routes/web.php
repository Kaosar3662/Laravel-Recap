<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignupController;

Route::get('/', [SignupController::class, 'index']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/signup', [SignupController::class, 'create']);

Route::post('/signup', [SignupController::class, 'store']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');Route::get('/profile', [UserController::class, 'index']);
});

Route::get('/profile', [UserController::class, 'index']);

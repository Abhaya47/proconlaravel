<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return "HELLO WELCOME";
});

Route::post('/login', [UserController::class, 'login']);
Route::post('/register', [UserController::class, 'create']);

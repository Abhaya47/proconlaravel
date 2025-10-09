<?php

use App\Http\Controllers\PointsController;
use App\Http\Controllers\WholeListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');


Route::post('/login', [UserController::class, 'login']);
Route::post('/register', [UserController::class, 'create']);

/**
 *
 */
Route::middleware('auth:sanctum')->group(function () {
    //user routes
    Route::post('/logout', [UserController::class, 'logout']);
    //wholeList routes
    Route::get('/list', [WholeListController::class, 'show']);
    Route::post('/list', [WholeListController::class, 'create']);
    Route::patch('/list', [WholeListController::class, 'update']);
    Route::delete('/list', [WholeListController::class, 'destroy']);
    //Points routes
    Route::get('/point', [PointsController::class, 'show']);
    Route::post('/point', [PointsController::class, 'create']);
    Route::patch('/point', [PointsController::class, 'update']);
    Route::delete('/point', [PointsController::class, 'destroy']);
});

<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PointsController;
use App\Http\Controllers\WholeListController;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::post('/register', [UserController::class, 'create'])->name('register');
Route::middleware('throttle:Unauthorized')->group(function () {
    Route::post('/login', [UserController::class, 'login'])->name('login');

});

/**
 *
 */
Route::middleware('auth:sanctum')->group(function () {
    //user routes
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    //wholeList routes
    Route::get('/list', [WholeListController::class, 'show']);
    Route::post('/list', [WholeListController::class, 'create']);
    Route::patch('/list', [WholeListController::class, 'update']);
    Route::delete('/list', [WholeListController::class, 'destroy']);
    //Points routes
    Route::controller(PointsController::class)
        ->middleware('throttle:api')
        ->group(function () {
        Route::get('/point',  'show')->name('pointShow');
        Route::post('/point',  'create');
        Route::patch('/point', 'update');
        Route::delete('/point',  'destroy');
    });
    //Comment routes
    Route::controller(CommentController::class)->group(function () {
        Route::get('/comment',  'show');
        Route::post('/comment', 'store');
        Route::patch('/comment', 'update');
        Route::delete('/comment', 'destroy');
    });


});

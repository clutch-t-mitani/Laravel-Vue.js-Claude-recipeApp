<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// 認証ルート
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');


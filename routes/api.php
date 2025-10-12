<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ImageUploadController;

// Route::get('/recipes', [RecipeController::class, 'apiIndex']);
// Route::get('/recipe/{id}', [RecipeController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/recipes', [RecipeController::class, 'apiIndex']);
    Route::get('/recipe/{id}', [RecipeController::class, 'show']);

    // 画像管理
    Route::get('/images', [ImageUploadController::class, 'index']);
    Route::post('/fileupload', [ImageUploadController::class, 'upload']);

    // 認証ユーザー情報取得
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

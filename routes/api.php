<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Storage;

Route::get('/recipes', [RecipeController::class, 'apiIndex']);
Route::get('/recipe/{id}', [RecipeController::class, 'show']);

Route::post('/fileupload', function (Request $request) {

    if (!$request->hasFile('file')) {
        return response()->json(['error' => 'no file'], 400);
    }

    $fileName = request()->file->getClientOriginalName();
    
    // ローカル用
    // request()->file->storeAs('uploads', $file_name, 'public');

    // S3
    Storage::disk('s3')->putFileAs('uploads', request()->file, $fileName);
    $filePath = Storage::disk('s3')->temporaryUrl(
        'uploads/' . $fileName, now()->addMinutes(15)
    );
    

    return response()->json([
        'file_name' => $fileName,
        'file_path' => $filePath,
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

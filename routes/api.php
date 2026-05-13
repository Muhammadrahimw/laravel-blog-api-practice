<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json([
        'message' => 'hello'
    ]);
});

Route::get('/posts', [PostController::class, 'index']);

Route::get('/post/{id}', [PostController::class, 'getOnePost']);

Route::post('/posts', [PostController::class, 'store']);

Route::delete('/post/{id}', [PostController::class, 'deletePost']);
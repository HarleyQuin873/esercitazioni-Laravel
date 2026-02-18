<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/posts', [PostController::class, 'index']); //li prende tutti
Route::get('/posts/{id}', [PostController::class, 'show']); //ne prende solo uno
Route::post('/posts', [PostController::class, 'store']); //voglio inserire qualcosa in tutti i post
Route::put('/posts/{id}', [PostController::class, 'update']); //voglio modificare quel post con quel id
Route::delete('/posts/{id}', [PostController::class, 'destroy']); //voglio eliminare il post con quel id

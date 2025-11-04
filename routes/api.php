<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NotesController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Selamat datang di API Laravel pertamamu!'
    ]);
});

Route::get('/welcome', [WelcomeController::class, 'index']);

Route::get('/halo/{nama}', function ($nama) {
    return response()->json([
        'pesan' => "Halo $nama, selamat belajar Laravel API!"
    ]);
});

Route::get('/users', [UserController::class, 'index']);

Route::get('/users/{id}', [UserController::class, 'show']);

Route::post('/users', [UserController::class, 'store']);

Route::post('/notes', [NotesController::class, 'store']); 

Route::get('/notes', [NotesController::class, 'index']);

Route::get('/notes/{id}', [NotesController::class, 'show']);

Route::put('/notes', [NotesController::class, 'update']);

Route::delete('/notes', [NotesController::class, 'destroy']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/profile', function (Request $request) {
    return response()->json([
        'success' => true,
        'data' => $request->user()
    ]);
});


Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);




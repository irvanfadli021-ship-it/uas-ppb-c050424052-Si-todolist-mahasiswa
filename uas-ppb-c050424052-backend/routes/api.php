<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\MeController;
use App\Http\Controllers\Api\Auth\ProfileController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\TodoController;
use App\Http\Controllers\Api\SubTaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

define('API_TODO_PATH', '/todos/{todo}');

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
    Route::get('/me', MeController::class);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    // Kategoris
    Route::get('/kategoris', [KategoriController::class, 'index']);

    Route::get('/todos', [TodoController::class, 'index']);
    Route::post('/todos', [TodoController::class, 'store']);
    Route::get(API_TODO_PATH, [TodoController::class, 'show']);
    Route::put(API_TODO_PATH, [TodoController::class, 'update']);
    Route::delete(API_TODO_PATH, [TodoController::class, 'destroy']);
    Route::patch(API_TODO_PATH . '/status', [TodoController::class, 'updateStatus']);

    // Sub-Tasks
    Route::post('/todos/{todo}/sub-tasks', [SubTaskController::class, 'store']);
    Route::patch('/sub-tasks/{subTask}', [SubTaskController::class, 'update']);
    Route::delete('/sub-tasks/{subTask}', [SubTaskController::class, 'destroy']);
});

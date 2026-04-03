<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WorkerController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/profile', function (Request $request) {
    return response()->json($request->user());
});

// Product Routes
Route::post('/add-product', [ProductController::class, 'store']);
Route::get('/products', [ProductController::class, 'index']);
Route::put('/update-product/{id}', [ProductController::class, 'update']);
Route::delete('/delete-product/{id}', [ProductController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Worker APIs
|--------------------------------------------------------------------------
*/

Route::get('/workers', [WorkerController::class, 'getAllWorkers']);

Route::get('/workers/{profession}', [WorkerController::class, 'getWorkersByProfession']);

Route::get('/worker/{profession}/{workerId}', [WorkerController::class, 'getWorkerProfile']);
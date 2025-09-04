<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register' ,[ AuthController::class , 'register']);
Route::post('/login' ,[ AuthController::class , 'login']);


Route::middleware('auth:sanctum')->prefix('wallet')->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/deposit', [TransactionController::class, 'deposit']);
    Route::post('/withdraw', [TransactionController::class, 'withdraw']);
});

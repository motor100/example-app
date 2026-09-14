<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Оборачиваем наши книги в защитную броню throttle Rate Limiter
Route::middleware('throttle:api')->group(function () {
    Route::apiResource('books', BookController::class);
});

// Нагрузочное тестирование
Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

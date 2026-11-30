<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PostgreController;
use App\Http\Controllers\RedisController;

Route::get('/', function () {
    return view('welcome');
});

// Тестирование posgresql
Route::get('/without-join', [PostgreController::class, 'without_join']);

// Тестирование Redis
Route::get('/redis', [RedisController::class, 'start']);


// Route для редиректа
Route::get('/abc{model}', [MainController::class, 'link_redirect']);

// Тестирование замыканий callback/closure
Route::get('/callback', [MainController::class, 'callback']);

// Тестирование замыканий callback
Route::get('/callback2', [MainController::class, 'callback2']);

// Тестирование замыканий closure
Route::get('/callback3', [MainController::class, 'callback3']);

// Тестирование замыканий closure
Route::get('/callback4', [MainController::class, 'callback4']);

// Обучение callback
Route::get('/callback5', [MainController::class, 'callback5']);

// Обучение closure
Route::get('/closure6', [MainController::class, 'closure6']);

// Тестирование вывода и отправки в контроллер PoliMorph связей (отношений)
Route::get('/polimorph', [MainController::class, 'polimorph'])->name('polimorph');

// Тестирование вывода и отправки в контроллер PoliMorph связей (отношений) хэндлер
Route::post('/polimorph-store', [MainController::class, 'polimorph_store'])->name('polimorph.store');

// Воркер
Route::get('/worker', [MainController::class, 'worker']);
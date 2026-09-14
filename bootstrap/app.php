<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
        */

        // 1. Принудительный JSON для всех ошибок в API
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // 2. Универсальный перехватчик финального ответа
        $exceptions->respond(function ($response, Throwable $e, Request $request) {
            // Проверяем, что это запрос к API и что Laravel уже определил ошибку как 404 (Not Found)
            if ($request->is('api/*') && $response->getStatusCode() === 404) {
                return response()->json([
                    'error' => true,
                    'message' => 'Запрашиваемый ресурс не найден.'
                ], 404);
            }

            // Перехват 405 (Метод не поддерживается)
            if ($response->getStatusCode() === 405) {
                return response()->json([
                    'error' => true,
                    'message' => 'Этот метод запроса не поддерживается для данного адреса.'
                ], 405);
            }

            // Делаем замену ТОЛЬКО если в .env выключен дебаг (APP_DEBUG=false) 405 (Ошибка сервера)
            if ($response->getStatusCode() === 500 && !config('app.debug')) {
                return response()->json([
                    'error' => true,
                    'message' => 'Something went wrong on our side. Please try again later.'
                ], 500);
            }

            // Перехват 429 (Слишком много запросов)
            if ($response->getStatusCode() === 429) {
                return response()->json([
                    'error' => true,
                    'message' => 'Too many requests. Please slow down.'
                ], 429);
            }

            return $response;
        });

    })->create();

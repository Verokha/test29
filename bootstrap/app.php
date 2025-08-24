<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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

        $exceptions->render(function (NotFoundHttpException $exception) {
            return response()->json([
                'message' => 'Ресурс не найден',
            ], 404);
        });

        $exceptions->render(function (ValidationException $exception) {
            return response()->json([
                'message' => 'Ошибка валидации',
                'errors' => $exception->errors(),
            ], 422);
        });

        $exceptions->render(function (AuthenticationException $exception) {
            return response()->json([
                'message' => 'Не авторизован',
            ], 401);
        });

        $exceptions->render(function (HttpException $exception) {
            $statusCode = $exception->getStatusCode();
            $message = match ($statusCode) {
                403 => 'Доступ запрещен',
                default => $exception->getMessage(),
            };

            return response()->json([
                'message' => $message,
            ], $statusCode);
        });
    })->create();

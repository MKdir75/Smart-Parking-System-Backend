<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Custom middleware aliases
        $middleware->alias([
            'jwt.auth' => \App\Http\Middleware\JwtMiddleware::class,
            'role'     => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withProviders([
        App\Providers\RouteServiceProvider::class, // Custom provider register
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        // Validation error JSON response
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors'  => $e->errors(),
            ], $e->status);
        });

        // Generic error JSON response
        $exceptions->render(function (\Throwable $e, $request) {
            return response()->json([
                'error'   => 'Server Error',
                'message' => $e->getMessage(),
            ], 500);
        });
    })
    ->create();

<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
<<<<<<< HEAD
            'auth401' => \App\Http\Middleware\AuthRequire401::class
=======
            'auth.401' => \App\Http\Middleware\RequireAuth401::class
>>>>>>> 2e220e3040973b2f4ae2d7785715ad4ae365d57d
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

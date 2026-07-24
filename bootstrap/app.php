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
        // Keep accounts still on plaintext/MD5 on the change-password screen until upgraded.
        $middleware->appendToGroup('web', \App\Http\Middleware\ForcePasswordReset::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

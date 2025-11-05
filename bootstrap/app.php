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
        // Alias it so you can still refer to 'admin' if you like:
            $middleware->alias([
                'role' => \App\Http\Middleware\RoleMiddleware::class,
                // 'check.ad.package' => \App\Http\Middleware\CheckAdPackage::class,
                // \App\Http\Middleware\PreventBackHistory::class,
                // // 'admin' => RoleMiddleware::class,
                // // 'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

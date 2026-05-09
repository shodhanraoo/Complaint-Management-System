<?php

// app/Http/Kernel.php
// Add 'auth.manager' to the $middlewareAliases (or $routeMiddleware in older Laravel)
// In Laravel 10+, open bootstrap/app.php and add to withMiddleware():

/*
|--------------------------------------------------------------------------
| OPTION A — Laravel 10+ (bootstrap/app.php)
|--------------------------------------------------------------------------
| Open your bootstrap/app.php and update the withMiddleware() section:
|
|   ->withMiddleware(function (Middleware $middleware) {
|       $middleware->alias([
|           'auth.manager' => \App\Http\Middleware\AuthenticateManager::class,
|       ]);
|   })
|
|--------------------------------------------------------------------------
| OPTION B — Laravel 9 / older (app/Http/Kernel.php)
|--------------------------------------------------------------------------
| Find the $routeMiddleware array and add:
|
|   protected $routeMiddleware = [
|       // ...existing entries...
|       'auth.manager' => \App\Http\Middleware\AuthenticateManager::class,
|   ];
*/

// ─────────────────────────────────────────────────────────────────────────────
// FULL bootstrap/app.php (Laravel 10+ drop-in)
// ─────────────────────────────────────────────────────────────────────────────

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register the custom manager auth guard middleware
        $middleware->alias([
            'auth.manager' => \App\Http\Middleware\AuthenticateManager::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

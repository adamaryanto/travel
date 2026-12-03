<?php

use App\Http\Middleware\EnsureUserActive;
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
        // Login admin bernama admin.login dengan URL /login — arahkan
        // tamu yang belum login ke halaman login admin.
        $middleware->redirectGuestsTo('/login');
        $middleware->web(append: [EnsureUserActive::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

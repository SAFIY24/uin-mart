<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureAdminArea;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware untuk melindungi halaman admin
        $middleware->alias([
            'admin' => EnsureAdmin::class,
        ]);

        // Membatasi admin agar tetap berada di area admin
        $middleware->web(append: [
            EnsureAdminArea::class,
        ]);

        // Mengarahkan tamu ke halaman login
        $middleware->redirectGuestsTo(
            fn () => route('login')
        );

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();
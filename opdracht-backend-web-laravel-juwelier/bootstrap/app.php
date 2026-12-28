<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Support\ErrorNotifier;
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
        $middleware->alias([
            'admin' => IsAdmin::class,
        ]);

        // Beveiligingsheaders op elke webpagina
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions) {
        // Wachtwoorden nooit in logs of foutmeldingen terugsturen
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
            'code',
            'recovery_code',
        ]);

        // Onverwachte fouten (geen 404, validatie, ...) ook per mail melden,
        // naast het gewone logbestand. Zie App\Support\ErrorNotifier.
        $exceptions->report(function (Throwable $e) {
            ErrorNotifier::report($e);
        });
    })->create();

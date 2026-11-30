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
    ->withMiddleware(function (Middleware $middleware) {
        // REGISTRE OS APELIDOS DOS MIDDLEWARES AQUI:
        $middleware->alias([
            'active' => \App\Http\Middleware\CheckActiveUser::class,
            'is_admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    }) // <-- Fechamento correto do withMiddleware adicionado aqui!
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
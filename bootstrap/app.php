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
        $middleware->alias([
            'tenant' => \App\Http\Middleware\IdentifyTenant::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'designer' => \App\Http\Middleware\DesignerMiddleware::class,
            'resolve-domain' => \App\Http\Middleware\ResolveCustomDomain::class,
        ]);

        $middleware->append(\App\Http\Middleware\IdentifyTenant::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

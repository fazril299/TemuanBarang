<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    // nyambungin jalur url ke file routes/web.php & console.php
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // pasang satpam global & alias buat dipanggil di routes/web.php
    ->withMiddleware(function (Middleware $middleware): void {
        // tiap buka web otomatis lewat SecurityHeadersMiddleware.php
        $middleware->appendToGroup('web', SecurityHeadersMiddleware::class);
        // alias 'admin' di routes/web.php manggil EnsureUserIsAdmin.php
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

<?php

// ============================================================
// FILE: bootstrap/app.php
// PURPOSE: Laravel application bootstrap file.
//          RoleMiddleware ko yahan alias ke sath register kiya hai
//          taake routes/web.php mein 'role:user' / 'role:admin' kaam kare
// ============================================================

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
        // ── REGISTER ROLE MIDDLEWARE ──────────────────────────
        // 'role' alias routes/web.php mein use hota hai:
        // middleware(['auth', 'role:admin']) ya middleware(['auth', 'role:user'])
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
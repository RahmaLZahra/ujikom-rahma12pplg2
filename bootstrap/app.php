<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminAuth; // ✅ pastikan ada

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ✅ Daftarin alias supaya bisa dipakai di route
        $middleware->alias([
            'admin.auth' => AdminAuth::class,
        ]);

        // ✅ (opsional) Pakai juga di grup web langsung kalau masih nggak kebaca
        // $middleware->web([
        //     AdminAuth::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

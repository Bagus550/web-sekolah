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
        // Percayai semua proxy (ngrok, Cloudflare Tunnel, dll.)
        // agar header X-Forwarded-Proto & X-Forwarded-Host terbaca benar
        $middleware->trustProxies(at: '*');

        // Otomatis mendeteksi URL tunnel (ngrok, dll.) agar asset CSS/JS
        // selalu dimuat dari domain yang benar tanpa perlu ubah .env
        $middleware->prepend(\App\Http\Middleware\TrustTunnelUrls::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

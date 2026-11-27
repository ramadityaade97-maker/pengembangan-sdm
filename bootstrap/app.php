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
        // Aset (CSS/JS/gambar) dihasilkan helper asset() berdasarkan skema request.
        // Di balik proxy/CDN (Cloudflare tunnel, hosting produksi), request asli
        // selalu HTTP, sehingga URL aset jadi http:// dan diblokir browser sebagai
        // mixed content pada halaman HTTPS. Memberi tahu Laravel untuk mempercayai
        // header X-Forwarded-Proto membuat asset() menghasilkan https:// yang benar.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

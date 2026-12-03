<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    // otomatis kepasang ke semua route web lewat bootstrap/app.php
    public function handle(Request $request, Closure $next): Response
    {
        // jalanin request dulu baru tempel header keamanan di response
        $response = $next($request);

        // cegah browser nebak tipe file sembarangan (anti MIME-sniffing)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // biar web gabisa di-embed iframe dari domain lain
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // batasi info URL asal waktu klik link ke luar
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // matiin akses kamera, mic, lokasi yang emang ga dipake
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }
}

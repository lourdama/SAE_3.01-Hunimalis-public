<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        $nonce = app('csp-nonce');

        $csp =
            // 1. DÉFAUT
            "default-src 'self'; " .

            // 2. SCRIPTS
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' 'unsafe-hashes' " .
            "http://51.83.36.122:5173 " . // Vite Server
            "https://cdnjs.cloudflare.com " .
            "https://cdn.jsdelivr.net " .
            "https://unpkg.com " .
            "https://code.jquery.com " .
            "https://api-adresse.data.gouv.fr " .
            "https://ipinfo.io; " .

            // 3. STYLES
            "style-src 'self' 'unsafe-inline' " .
            "http://51.83.36.122:5173 " . // Vite CSS
            "https://cdnjs.cloudflare.com " .
            "https://unpkg.com " .
            "https://code.jquery.com; " .

            // 4. IMAGES
            "img-src 'self' data: blob: " .
            "https://tile.openstreetmap.org " .
            "https://images.unsplash.com " .
            "https://cdnjs.cloudflare.com " .
            "https://unpkg.com " .
            "https://www.svgrepo.com " .
            "https://media.botpress.cloud; " .

            // 5. FONTS
            "font-src 'self' data: " .
            "http://51.83.36.122:5173 " .
            "https://cdnjs.cloudflare.com " .
            "https://cdn.botpress.cloud; " .

            // 6. CONNEXIONS (AJAX / WebSockets)
            "connect-src 'self' " .
            "http://51.83.36.122:5173 " . // HTTP Vite
            "ws://51.83.36.122:5173 " .   // WebSocket Vite (HMR)
            "https://unpkg.com " .
            "https://tile.openstreetmap.org " .
            "https://api-adresse.data.gouv.fr " .
            "https://ipinfo.io; " .

            // 7. MÉDIAS
            "media-src 'self' data: blob:; " .

            // 8. IFRAMES
            "frame-src 'self' https://www.youtube.com https://app.powerbi.com/;";

        $response->headers->set('Content-Security-Policy', $csp);

        $permissionsPolicy = "camera=(), microphone=(), geolocation=(self), browsing-topics=()";
        $response->headers->set('Permissions-Policy', $permissionsPolicy);

        // HSTS activé seulement si Https
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
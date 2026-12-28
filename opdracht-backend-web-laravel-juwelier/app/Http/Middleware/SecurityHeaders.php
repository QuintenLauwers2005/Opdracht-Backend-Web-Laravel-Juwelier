<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Voegt beveiligingsheaders toe aan elke webpagina.
 *
 * - X-Content-Type-Options: browser mag bestandstypes niet "raden"
 * - X-Frame-Options / frame-ancestors: site mag niet in een iframe (clickjacking)
 * - Referrer-Policy: geef geen volledige URL's door aan andere sites
 * - Permissions-Policy: camera, microfoon, locatie... uitgeschakeld
 * - Strict-Transport-Security: browser gebruikt voortaan enkel HTTPS
 * - Content-Security-Policy: enkel scripts/stijlen van toegelaten bronnen
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        // HSTS enkel over HTTPS, anders negeert de browser het toch
        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // CSP staat standaard alleen aan in productie: de Vite dev-server
        // laadt scripts van een andere poort en zou anders geblokkeerd worden.
        if (config('shop.csp_enabled')) {
            $headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            // Alpine.js evalueert x-data / @click expressies en heeft daarom 'unsafe-eval' nodig
            "script-src 'self' 'unsafe-eval'",
            // Alpine (x-show) en de SVG's zetten inline stijlen
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net",
            "font-src 'self' https://fonts.bunny.net",
            "img-src 'self' data:",
            "connect-src 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "object-src 'none'",
        ]);
    }
}

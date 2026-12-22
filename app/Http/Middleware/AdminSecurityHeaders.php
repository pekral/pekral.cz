<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

final class AdminSecurityHeaders
{

    /**
     * @param \Closure(\Illuminate\Http\Request): \Symfony\Component\HttpFoundation\Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Vite::useCspNonce();
        $response = $next($request);
        $devServer = $this->devServerOrigin();

        $response->headers->set('Content-Security-Policy', implode('; ', [
            'default-src \'self\'',
            'script-src \'self\' \'nonce-' . $nonce . '\'' . $devServer,
            'style-src \'self\' \'nonce-' . $nonce . '\'' . $devServer,
            'img-src \'self\' data: blob:',
            'font-src \'self\'',
            'connect-src \'self\'' . $devServer . str_replace('https://', ' wss://', $devServer),
            'object-src \'none\'',
            'base-uri \'none\'',
            'form-action \'self\'',
            'frame-ancestors \'none\'',
        ]));
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    private function devServerOrigin(): string
    {
        if (!Vite::isRunningHot()) {
            return '';
        }

        $hotUrl = trim((string) file_get_contents(public_path('hot')));

        return ' ' . rtrim($hotUrl, '/');
    }

}

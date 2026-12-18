<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class ConfigureProxyRequest
{
    /**
     * Paksa skema HTTPS dan sajikan hasil Vite build statis saat diakses lewat proxy/domain publik (mis. Cloudflare Tunnel).
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('x-forwarded-proto') === 'https' || $request->isSecure()) {
            URL::forceScheme('https');
        }

        $host = strtolower($request->getHost());
        $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true);

        if (! $isLocalHost) {
            Vite::useHotFile(storage_path('framework/vite-public-build.disabled'));
        } else {
            Vite::useHotFile(public_path('hot'));
        }

        return $next($request);
    }
}

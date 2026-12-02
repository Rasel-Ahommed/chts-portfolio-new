<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceSsl
{
    /**
     * Admin → Settings → General Setting → "Force SSL".
     * Redirects plain HTTP to HTTPS and makes every generated URL use https.
     * Skipped in the local environment so development over http keeps working.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!gs('force_ssl') || app()->environment('local')) {
            return $next($request);
        }

        URL::forceScheme('https');

        if (!$this->isSecure($request)) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        return $next($request);
    }

    /**
     * Also honour HTTPS terminated by a proxy/CDN in front of PHP (e.g. Cloudflare),
     * otherwise the redirect would loop forever.
     */
    protected function isSecure(Request $request): bool
    {
        if ($request->secure()) {
            return true;
        }

        if (strtolower((string) $request->header('X-Forwarded-Proto')) === 'https') {
            return true;
        }

        $cfVisitor = json_decode((string) $request->header('CF-Visitor'), true);
        return is_array($cfVisitor) && ($cfVisitor['scheme'] ?? null) === 'https';
    }
}

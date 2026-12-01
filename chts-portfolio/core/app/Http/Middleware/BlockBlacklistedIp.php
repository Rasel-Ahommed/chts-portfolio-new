<?php

namespace App\Http\Middleware;

use App\Models\IpBlacklist;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockBlacklistedIp
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isAdminRoute($request)) {
            return $next($request);
        }

        if (IpBlacklist::where('ip_address', getRealIP())->exists()) {
            abort(403);
        }

        return $next($request);
    }

    protected function isAdminRoute(Request $request): bool
    {
        return $request->is('admin') || $request->is('admin/*');
    }
}

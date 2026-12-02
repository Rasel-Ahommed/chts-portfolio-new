<?php

namespace App\Http\Middleware;

use App\Lib\ClientInfo;
use App\Models\IspBlacklist;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class BlockBlacklistedIsp
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isAdminRoute($request)) {
            return $next($request);
        }

        // Nothing blocked: skip the external ISP lookup so visitors don't wait for it
        if (empty($this->blockedIsps())) {
            return $next($request);
        }

        $network = ClientInfo::ispInfo();

        if (! empty($network) && $this->isBlocked($network)) {
            abort(403);
        }

        return $next($request);
    }

    protected function blockedIsps(): array
    {
        return Cache::remember('blocked_isp_names', now()->addMinutes(10), function () {
            return IspBlacklist::pluck('isp_name')->map(function ($name) {
                return mb_strtolower(trim($name));
            })->filter()->values()->all();
        });
    }

    protected function isBlocked(array $network): bool
    {
        $blockedIsps = $this->blockedIsps();

        if (empty($blockedIsps)) {
            return false;
        }

        $candidates = array_filter([
            mb_strtolower(trim($network['isp'] ?? '')),
            mb_strtolower(trim($network['org'] ?? '')),
        ]);

        foreach ($candidates as $candidate) {
            if (in_array($candidate, $blockedIsps, true)) {
                return true;
            }
        }

        return false;
    }

    protected function isAdminRoute(Request $request): bool
    {
        return $request->is('admin') || $request->is('admin/*');
    }
}

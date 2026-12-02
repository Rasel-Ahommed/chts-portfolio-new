<?php

namespace App\Lib;

use App\Models\Visitor;
use Illuminate\Support\Facades\Cache;

class VisitorRecorder
{
    public static function record(): void
    {
        if (!gs('visitor_record')) {
            return;
        }

        // Record after the response has been sent, so the location/ISP lookups
        // (external HTTP calls for new visitors) never delay the page.
        app()->terminating(function () {
            static::store();
        });
    }

    protected static function store(): void
    {
        try {

            $ip = getRealIP();

            $isLocalIp = filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false;

            if ($isLocalIp) {
                $location = [
                    'country' => ['Local Development'],
                    'code' => ['LOCAL'],
                    'city' => ['Local Development'],
                    'area' => [''],
                    'lat' => ['0.0'],
                    'long' => ['0.0'],
                ];
                $isp = [];
            } else {
                $location = Cache::remember("visitor_geo:{$ip}", now()->addDay(), function () use ($ip) {
                    try {
                        return ClientInfo::ipInfo();
                    } catch (\Throwable) {
                        return [];
                    }
                });

                try {
                    $isp = ClientInfo::ispInfo($ip);
                } catch (\Throwable) {
                    $isp = [];
                }
            }

            $userAgent = osBrowser();

            $visitor = new Visitor();
            $visitor->ip = $ip;
            $visitor->country = $location['country'][0] ?? null;
            $visitor->country_code = $location['code'][0] ?? null;
            $visitor->city = $location['city'][0] ?? null;
            $visitor->state = $location['area'][0] ?? null;
            $visitor->latitude = $location['lat'][0] ?? null;
            $visitor->longitude = $location['long'][0] ?? null;
            $visitor->isp = $isp['isp'] ?? null;
            $visitor->browser = $userAgent['browser'] ?? null;
            $visitor->os = $userAgent['os_platform'] ?? null;
            $visitor->url = request()->fullUrl();
            $visitor->save();
        } catch (\Throwable) {
            // Visitor tracking must never break the page for a real visitor.
        }
    }
}

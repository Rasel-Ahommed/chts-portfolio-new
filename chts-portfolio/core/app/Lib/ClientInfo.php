<?php

namespace App\Lib;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ClientInfo{

    /**
    * Get requestor IP information
    *
    * @return array
    */
	public static function ipInfo()
	{
	    $ip = getRealIP();

		$context = stream_context_create(['http' => ['timeout' => 3]]);
		$raw = @file_get_contents("http://ip-api.com/json/$ip", false, $context);
		$response = $raw ? json_decode($raw) : null;
		if($response && $response->status == 'success'){
			$data['country'] = [$response->country  ?? ''];
			$data['city'] = [$response->city  ?? ''];
			$data['area'] = [$response->regionName  ?? ''];
			$data['code'] = [$response->countryCode  ?? ''];
			$data['long'] = [$response->lon  ?? ''];
			$data['lat'] = [$response->lat  ?? ''];
			$data['ip'] = $ip;
			$data['time'] = date('Y-m-d h:i:s A');
		}else{
			$data = [];
		}

	    return $data;
	}

    /**
    * Get requestor ISP / organization information.
    *
    * @return array
    */
    public static function ispInfo($ip = null)
    {
        $ip = $ip ?? getRealIP();

        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return [];
        }

        return Cache::remember("client_isp_info:{$ip}", now()->addDay(), function () use ($ip) {
            try {
                // ip-api.com's free plan only serves plain http (https returns 403 "SSL unavailable")
                $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,message,isp,org,query',
                ]);
            } catch (\Throwable $throwable) {
                return [];
            }

            if (! $response->successful()) {
                return [];
            }

            $data = $response->json();

            if (($data['status'] ?? null) !== 'success') {
                return [];
            }

            return [
                'ip' => $ip,
                'isp' => trim((string) ($data['isp'] ?? '')),
                'org' => trim((string) ($data['org'] ?? '')),
            ];
        });
    }

    /**
    * Get requestor operating system information
    *
    * @return array
    */
	public static function osBrowser(){
	    $userAgent = $_SERVER['HTTP_USER_AGENT'];
	    $osPlatform = "Unknown OS Platform";
	    $osArray = array(
	        '/windows nt 10/i' => 'Windows 10',
	        '/windows nt 6.3/i' => 'Windows 8.1',
	        '/windows nt 6.2/i' => 'Windows 8',
	        '/windows nt 6.1/i' => 'Windows 7',
	        '/windows nt 6.0/i' => 'Windows Vista',
	        '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
	        '/windows nt 5.1/i' => 'Windows XP',
	        '/windows xp/i' => 'Windows XP',
	        '/windows nt 5.0/i' => 'Windows 2000',
	        '/windows me/i' => 'Windows ME',
	        '/win98/i' => 'Windows 98',
	        '/win95/i' => 'Windows 95',
	        '/win16/i' => 'Windows 3.11',
	        '/macintosh|mac os x/i' => 'Mac OS X',
	        '/mac_powerpc/i' => 'Mac OS 9',
	        '/linux/i' => 'Linux',
	        '/ubuntu/i' => 'Ubuntu',
	        '/iphone/i' => 'iPhone',
	        '/ipod/i' => 'iPod',
	        '/ipad/i' => 'iPad',
	        '/android/i' => 'Android',
	        '/blackberry/i' => 'BlackBerry',
	        '/webos/i' => 'Mobile'
	    );
	    foreach ($osArray as $regex => $value) {
	        if (preg_match($regex, $userAgent)) {
	            $osPlatform = $value;
	        }
	    }
	    $browser = "Unknown Browser";
	    $browserArray = array(
	        '/msie/i' => 'Internet Explorer',
	        '/firefox/i' => 'Firefox',
	        '/safari/i' => 'Safari',
	        '/chrome/i' => 'Chrome',
	        '/edge/i' => 'Edge',
	        '/opera/i' => 'Opera',
	        '/netscape/i' => 'Netscape',
	        '/maxthon/i' => 'Maxthon',
	        '/konqueror/i' => 'Konqueror',
	        '/mobile/i' => 'Handheld Browser'
	    );
	    foreach ($browserArray as $regex => $value) {
	        if (preg_match($regex, $userAgent)) {
	            $browser = $value;
	        }
	    }

	    $data['os_platform'] = $osPlatform;
	    $data['browser'] = $browser;

	    return $data;
	}

}

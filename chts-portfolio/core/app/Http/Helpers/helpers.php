<?php

use App\Lib\ClientInfo;
use App\Lib\FileManager;
use App\Models\GeneralSetting;
use App\Notify\Notify;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

function slug($string)
{
    return Str::slug($string);
}

function getPageSections($arr = false)
{
    $schemaPath = resource_path('views/frontend/sections.json');
    $sections = file_exists($schemaPath)
        ? json_decode(file_get_contents($schemaPath), true)
        : [];

    if (!is_array($sections)) {
        $sections = [];
    }

    if ($arr) {
        return $sections;
    }
    return json_decode(json_encode($sections));
}

function frontendSectionListRoute($key)
{
    return $key === 'policy_pages'
        ? route('admin.frontend.policy.pages')
        : route('admin.frontend.sections', $key);
}

function frontendSectionElementRoute($key, $id = null)
{
    if ($key === 'policy_pages') {
        return $id
            ? route('admin.frontend.policy.pages.element', $id)
            : route('admin.frontend.policy.pages.element');
    }

    return $id
        ? route('admin.frontend.sections.element', [$key, $id])
        : route('admin.frontend.sections.element', $key);
}

function frontendImage($key, $image = null, $size = null)
{
    if ($image) {
        $path = 'assets/images/frontend/' . $key . '/' . $image;
        if (file_exists($path)) {
            return asset($path);
        }
    }

    if ($size) {
        return route('placeholder.image', $size);
    }

    return asset('assets/images/default.png');
}

function gs($key = null)
{
    $general = Cache::rememberForever('GeneralSetting', function () {
        return GeneralSetting::query()->first()?->getAttributes();
    });

    if (!$general) {
        return null;
    }

    $setting = new GeneralSetting();
    $setting->setRawAttributes($general, true);
    $setting->exists = true;

    if ($key) {
        return $setting->getAttribute($key);
    }

    return $setting;
}

function verificationCode($length)
{
    if ($length == 0) return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1).'9';
    return random_int($min,$max);
}

function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}

function getRealIP()
{
    $ip = request()->ip() ?? '127.0.0.1';
    //Deep detect ip
    if (filter_var(isset($_SERVER['HTTP_FORWARDED']) ? $_SERVER['HTTP_FORWARDED'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(isset($_SERVER['HTTP_FORWARDED_FOR']) ? $_SERVER['HTTP_FORWARDED_FOR'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(isset($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(isset($_SERVER['HTTP_X_REAL_IP']) ? $_SERVER['HTTP_X_REAL_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : '', FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    return $ip;
}

function siteLogo($type = null) {
    $name = $type ? "/logo_$type.png" : '/logo.png';
    return getImage(getFilePath('logoIcon') . $name);
}

function siteFavicon() {
    return getImage(getFilePath('logoIcon'). '/favicon.png');
}

function getImage($image, $size = null)
{
    $clean = '';
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }
    if ($size) {
        return route('placeholder.image', $size);
    }
    return asset('assets/images/default.png');
}

function fileManager()
{
    return new FileManager();
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function fileUploader($file, $location, $size = null, $old = null, $thumb = null,$filename = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location;
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->filename = $filename;
    $fileManager->upload();
    return $fileManager->filename;
}

function getPaginate($paginate = null)
{
    if (!$paginate) {
        $paginate = gs('paginate_number');
    }
    return $paginate;
}

function paginateLinks($data,$view = null)
{
    return $data->appends(request()->all())->links($view);
}

function diffForHumans($date)
{
    return Carbon::parse($date)->diffForHumans();
}

function showDateTime($date, $format = 'Y-m-d h:i A')
{
    return Carbon::parse($date)->translatedFormat($format);

    if (!$date) {
        return '-';
    }
    return Carbon::parse($date)->format($format);
}

function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}

function menuActive($routeName, $open = false)
{
    $class = $open ? 'active open' : 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $route) {
            if (request()->routeIs($route)) {
                return $class;
            }
        }
        return '';
    }

    return request()->routeIs($routeName) ? $class : '';
}

function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true,$pushImage = null)
{
    $globalShortCodes = [
        'site_name' => gs('site_name'),
        'site_currency' => gs('cur_text'),
        'currency_symbol' => gs('cur_sym'),
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->pushImage = $pushImage;
    $notify->userColumn = isset($user->id) ? $user->getForeignKey() : 'user_id';
    $notify->send();
}

function strLimit($title = null, $length = 10)
{
    return Str::limit($title, $length);
}

<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\ClientInfo;
use App\Models\Frontend;
use App\Models\IpBlacklist;
use App\Models\IspBlacklist;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GeneralSettingController extends Controller
{
    public function general()
    {
        $pageTitle = 'General Setting';
        $timezones = timezone_identifiers_list();
        $currentTimezone = array_search(config('app.timezone'), $timezones);
        return view('admin.setting.general', compact('pageTitle', 'timezones', 'currentTimezone'));
    }

    public function generalUpdate(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:40',
            'cur_text' => 'required|string|max:40',
            'cur_sym' => 'required|string|max:40',
            'base_color' => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'secondary_color' => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'timezone' => 'required|integer',
            'currency_format' => 'required|in:1,2,3',
            'paginate_number' => 'required|integer',
            'visitor_request_limit' => 'required|integer|min:1|max:100000',
            'visitor_time_minutes' => 'required|integer|min:1|max:1440',
            'visitor_lock_minutes' => 'required|integer|min:1|max:1440',
        ]);

        $timezones = timezone_identifiers_list();
        $timezone = isset($timezones[$request->timezone]) ? $timezones[$request->timezone] : 'UTC';

        $general = gs();
        $general->site_name = $request->site_name;
        $general->cur_text = $request->cur_text;
        $general->cur_sym = $request->cur_sym;
        $general->paginate_number = $request->paginate_number;
        $general->base_color = str_replace('#', '', $request->base_color);
        $general->secondary_color = str_replace('#', '', $request->secondary_color);
        $general->currency_format = $request->currency_format;
        $general->visitor_request_limit = $request->visitor_request_limit;
        $general->visitor_time_minutes = $request->visitor_time_minutes;
        $general->visitor_lock_minutes = $request->visitor_lock_minutes;
        $general->save();

        $timezoneFile = config_path('timezone.php');
        $content = '<?php $timezone = "' . $timezone . '" ?>';
        file_put_contents($timezoneFile, $content);
        $notify[] = ['success', 'General setting updated successfully'];
        return back()->withNotify($notify);
    }

    public function configurationUpdate(Request $request)
    {
        $fields = ['registration', 'force_ssl', 'agree', 'secure_password', 'ev', 'en', 'sv', 'sn', 'pn', 'visitor_record'];
        $request->validate(array_fill_keys($fields, 'required|boolean'));

        $general = gs();
        foreach ($fields as $field) {
            $general->{$field} = $request->boolean($field);
        }
        $general->save();

        return back()->withNotify([['success', 'Configuration updated successfully']]);
    }

    public function logoIcon()
    {
        $pageTitle = 'Logo & Favicon';
        return view('admin.setting.logo_icon', compact('pageTitle'));
    }

    public function logoIconUpdate(Request $request)
    {
        $request->validate([
            'logo' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);
        $path = getFilePath('logoIcon');
        if ($request->hasFile('logo')) {
            try {
                fileUploader($request->logo, $path, filename: 'logo.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the logo'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                fileUploader($request->favicon, $path, filename: 'favicon.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the favicon'];
                return back()->withNotify($notify);
            }
        }
        $notify[] = ['success', 'Logo & favicon updated successfully'];
        return back()->withNotify($notify);
    }

    public function robot()
    {
        $pageTitle = 'Robots TXT';
        $file = 'robots.txt';
        if (file_exists($file)) {
            $fileContent = file_get_contents($file);
        } else {
            $fileContent = null;
        }
        return view('admin.setting.robots', compact('pageTitle', 'fileContent'));
    }

    public function robotSubmit(Request $request)
    {
        $file = 'robots.txt';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->robots);
        $notify[] = ['success', 'Robots txt updated successfully'];
        return back()->withNotify($notify);
    }

    public function sitemap()
    {
        $pageTitle = 'Sitemap TXT';
        $file = 'sitemap.txt';
        if (file_exists($file)) {
            $fileContent = file_get_contents($file);
        } else {
            $fileContent = null;
        }
        return view('admin.setting.sitemap', compact('pageTitle', 'fileContent'));
    }

    public function sitemapSubmit(Request $request)
    {
        $file = 'sitemap.txt';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->sitemap);
        $notify[] = ['success', 'Sitemap updated successfully'];
        return back()->withNotify($notify);
    }

    public function cookie()
    {
        $pageTitle = 'GDPR Cookie';
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        if (!$cookie) {
            $cookie = new Frontend();
            $cookie->data_keys = 'cookie.data';
            $cookie->data_values = [
                'short_desc' => null,
                'description' => null,
                'status' => Status::DISABLE,
            ];
            $cookie->save();
        }

        return view('admin.setting.cookie', compact('pageTitle', 'cookie'));
    }

    public function cookieSubmit(Request $request)
    {
        $request->validate([
            'short_desc' => 'required|string|max:255',
            'description' => 'required',
        ]);

        $cookie = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        $cookie->data_values = [
            'short_desc' => $request->short_desc,
            'description' => $request->description,
            'status' => $request->status ? Status::ENABLE : Status::DISABLE,
        ];
        $cookie->save();

        $notify[] = ['success', 'Cookie policy updated successfully'];
        return back()->withNotify($notify);
    }

    public function ipBlocklist()
    {
        $pageTitle = 'IP Blocklist';
        $blockedIps = IpBlacklist::latest()->paginate(getPaginate());
        $currentIp = getRealIP();
        $currentIpBlocked = IpBlacklist::where('ip_address', $currentIp)->exists();

        return view('admin.setting.ip_blocklist', compact('pageTitle', 'blockedIps', 'currentIp', 'currentIpBlocked'));
    }

    public function ipBlocklistStore(Request $request)
    {
        $request->validate([
            'ip_address' => ['required', 'ip', 'unique:ip_blacklists,ip_address'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $ipBlacklist = new IpBlacklist();
        $ipBlacklist->ip_address = trim($request->ip_address);
        $ipBlacklist->reason = $request->reason;
        $ipBlacklist->save();

        $notify[] = ['success', 'IP added to the blocklist successfully'];
        return back()->withNotify($notify);
    }

    public function ipBlocklistDelete($id)
    {
        $ip = IpBlacklist::findOrFail($id);
        $ip->delete();

        $notify[] = ['success', 'IP removed from the blocklist successfully'];
        return back()->withNotify($notify);
    }

    public function ispBlocklist()
    {
        $pageTitle = 'ISP Blocklist';
        $blockedIsps = IspBlacklist::latest()->paginate(getPaginate());
        $currentIsp = ClientInfo::ispInfo();
        $currentIspBlocked = false;

        if (! empty($currentIsp)) {
            $currentCandidates = array_filter([
                mb_strtolower(trim($currentIsp['isp'] ?? '')),
                mb_strtolower(trim($currentIsp['org'] ?? '')),
            ]);

            $blockedNames = Cache::remember('blocked_isp_names', now()->addMinutes(10), function () {
                return IspBlacklist::pluck('isp_name')->map(function ($name) {
                    return mb_strtolower(trim($name));
                })->filter()->values()->all();
            });

            foreach ($currentCandidates as $candidate) {
                if (in_array($candidate, $blockedNames, true)) {
                    $currentIspBlocked = true;
                    break;
                }
            }
        }

        return view('admin.setting.isp_blocklist', compact('pageTitle', 'blockedIsps', 'currentIsp', 'currentIspBlocked'));
    }

    public function ispBlocklistStore(Request $request)
    {
        $request->validate([
            'isp_name' => ['required', 'string', 'max:120', 'unique:isp_blacklists,isp_name'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $ispBlockList = new IspBlacklist();
        $ispBlockList->isp_name = trim($request->isp_name);
        $ispBlockList->reason =  $request->reason;
        $ispBlockList->save();

        Cache::forget('blocked_isp_names');

        $notify[] = ['success', 'ISP added to the blocklist successfully'];
        return back()->withNotify($notify);
    }

    public function ispBlocklistDelete($id)
    {
        $isp = IspBlacklist::findOrFail($id);
        $isp->delete();

        Cache::forget('blocked_isp_names');

        $notify[] = ['success', 'ISP removed from the blocklist successfully'];
        return back()->withNotify($notify);
    }
}

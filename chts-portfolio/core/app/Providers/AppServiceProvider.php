<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Constants\Status;
use App\Lib\Searchable;
use App\Models\AdminNotification;
use App\Models\Frontend;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         Builder::mixin(new Searchable);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       $viewShare['emptyMessage'] = 'Data not found';
        view()->share($viewShare);

        RedirectResponse::macro('withNotify', function (array $notify) {
            /** @var RedirectResponse $this */
            return $this->with('notify', $notify);
        });

        view()->composer('admin.layouts.app', function ($view) {
            $view->with([
                'adminNotifications' => AdminNotification::where('is_read', Status::NO)->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('is_read', Status::NO)->count(),
            ]);
        });

        view()->composer(['frontend.layouts.master', 'frontend.partials.cookie'], function ($view) {
            static $cookie = false;
            if ($cookie === false) {
                $cookie = Frontend::where('data_keys', 'cookie.data')->first()?->data_values;
            }
            $view->with('cookie', $cookie);
            // Consent is required for analytics whenever the cookie banner is switched on in admin
            $view->with('cookieConsentRequired', $cookie && ($cookie->status ?? 0) == Status::ENABLE);
        });

        view()->composer('frontend.partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with('seo', $seo ? $seo->data_values : $seo);
        });

        Paginator::useBootstrapFive();
    }
}

<?php

use App\Http\Controllers\Admin\FrontendController;
use Illuminate\Support\Facades\Route;

Route::namespace('Auth')->middleware('guest:admin')->group(function () {
    Route::controller('LoginController')->group(function () {
        Route::get('/', 'showLoginForm')->name('login');
        Route::post('/', 'login')->name('login');
    });

    // Admin Password Reset
    Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function () {
        Route::get('reset', 'showLinkRequestForm')->name('reset');
        Route::post('reset', 'sendResetCodeEmail');
        Route::get('code-verify', 'codeVerify')->name('code.verify');
        Route::post('verify-code', 'verifyCode')->name('verify.code');
    });

    Route::controller('ResetPasswordController')->group(function () {
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'reset')->name('password.change');
    });
});

Route::middleware('auth:admin')->group(function () {
    Route::controller('AdminController')->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
        Route::get('profile', 'profile')->name('profile');
        Route::post('profile', 'profileUpdate')->name('profile.update');
        Route::get('password', 'password')->name('password');
        Route::post('password', 'passwordUpdate')->name('password.update');

        Route::get('notifications','notifications')->name('notifications');
        Route::get('notification/read/{id}','notificationRead')->name('notification.read');
        Route::get('notifications/read-all','readAllNotification')->name('notifications.read.all');
        Route::post('notifications/delete-all','deleteAllNotification')->name('notifications.delete.all');
        Route::post('notifications/delete-single/{id}','deleteSingleNotification')->name('notifications.delete.single');
    });

    Route::namespace('Auth')->controller('LoginController')->group(function () {
        Route::post('logout', 'logout')->name('logout');
    });

    Route::controller('GeneralSettingController')->group(function () {
        Route::get('general-setting', 'general')->name('setting.general');
        Route::post('general-setting', 'generalUpdate');
        Route::post('system-configuration', 'configurationUpdate')->name('setting.configuration');

        Route::get('setting/logo-icon', 'logoIcon')->name('setting.logo.icon');
        Route::post('setting/logo-icon', 'logoIconUpdate')->name('setting.logo.icon');
        Route::get('setting/ip-blocklist', 'ipBlocklist')->name('setting.ip.blocklist');
        Route::post('setting/ip-blocklist', 'ipBlocklistStore')->name('setting.ip.blocklist.store');
        Route::post('setting/ip-blocklist/{id}', 'ipBlocklistDelete')->name('setting.ip.blocklist.delete');

        Route::get('setting/isp-blocklist', 'ispBlocklist')->name('setting.isp.blocklist');
        Route::post('setting/isp-blocklist', 'ispBlocklistStore')->name('setting.isp.blocklist.store');
        Route::post('setting/isp-blocklist/{id}', 'ispBlocklistDelete')->name('setting.isp.blocklist.delete');

        Route::get('robot', 'robot')->name('setting.robot');
        Route::post('robot', 'robotSubmit');

        Route::get('sitemap', 'sitemap')->name('setting.sitemap');
        Route::post('sitemap', 'sitemapSubmit');

        Route::get('cookie', 'cookie')->name('setting.cookie');
        Route::post('cookie', 'cookieSubmit');
    });

    // SEO
    Route::get('seo', 'FrontendController@seoEdit')->name('seo');

    Route::name('frontend.')->prefix('frontend')->group(function () {
        Route::controller('FrontendController')->group(function () {
            Route::post('update-seo', 'updateSeoContent')->name('seo.update');
            Route::get('index', 'index')->name('index');
            Route::get('policy-pages', 'frontendSections')->name('policy.pages')->defaults('key', 'policy_pages');
            Route::get('policy-pages/item/{id?}', function ($id = null) {
                return app(FrontendController::class)->frontendElement('policy_pages', $id);
            })->name('policy.pages.element');
            Route::get('frontend-sections/{key}', 'frontendSections')->name('sections');
            Route::post('frontend-content/{key}', 'frontendContent')->name('sections.content');
            Route::get('frontend-element/{key}/{id?}', 'frontendElement')->name('sections.element');
            Route::get('frontend-element-slug-check/{key}/{id?}', 'frontendElementSlugCheck')->name('sections.element.slug.check');
            Route::post('frontend-remove/{id}', 'remove')->name('remove');
        });

        // Page Builder
        Route::controller('PageBuilderController')->group(function () {
            Route::get('manage-pages', 'managePages')->name('manage.pages');
            Route::get('manage-pages/check-slug/{id?}', 'checkSlug')->name('manage.pages.check.slug');
            Route::post('manage-pages', 'managePagesSave')->name('manage.pages.save');
            Route::post('manage-pages/update', 'managePagesUpdate')->name('manage.pages.update');
            Route::post('manage-pages/delete/{id}', 'managePagesDelete')->name('manage.pages.delete');
            Route::get('manage-section/{id}', 'manageSection')->name('manage.section');
            Route::post('manage-section/{id}', 'manageSectionUpdate')->name('manage.section.update');
            Route::get('manage-seo/{id}', 'manageSeo')->name('manage.pages.seo');
            Route::post('manage-seo/{id}', 'manageSeoStore')->name('manage.pages.seo.update');
        });
    });

    // Extensions
    Route::controller('ExtensionController')->prefix('extensions')->name('extensions.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('status/{id}', 'status')->name('status');
    });

    // Visitors
    Route::controller('VisitorController')->prefix('visitors')->name('visitors.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('statistics', 'statistics')->name('statistics');
    });

    // UI Widgets (Sneat design reference, not real data)
    Route::get('widgets', 'WidgetController@index')->name('widgets');

    // Notification settings (channels + template editor)
    Route::name('setting.notification.')->controller('NotificationController')->prefix('notification')->group(function () {
        Route::get('global/email', 'globalEmail')->name('global.email');
        Route::post('global/email/update', 'globalEmailUpdate')->name('global.email.update');
        Route::get('global/sms', 'globalSms')->name('global.sms');
        Route::post('global/sms/update', 'globalSmsUpdate')->name('global.sms.update');
        Route::get('global/push', 'globalPush')->name('global.push');
        Route::post('global/push/update', 'globalPushUpdate')->name('global.push.update');
        Route::get('templates', 'templates')->name('templates');
        Route::get('template/edit/{type}/{id}', 'templateEdit')->name('template.edit');
        Route::post('template/update/{type}/{id}', 'templateUpdate')->name('template.update');
        Route::get('email/setting', 'emailSetting')->name('email');
        Route::post('email/setting', 'emailSettingUpdate');
        Route::post('email/test', 'emailTest')->name('email.test');
        Route::get('sms/setting', 'smsSetting')->name('sms');
        Route::post('sms/setting', 'smsSettingUpdate');
        Route::post('sms/test', 'smsTest')->name('sms.test');
        Route::get('notification/push/setting', 'pushSetting')->name('push');
        Route::post('notification/push/setting', 'pushSettingUpdate');
        Route::post('notification/push/setting/upload', 'pushSettingUpload')->name('push.upload');
        Route::get('notification/push/setting/download', 'pushSettingDownload')->name('push.download');
    });

    // Send notification to users
    Route::controller('ManageUsersController')->name('users.')->prefix('users')->group(function () {
        Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
        Route::post('send-notification/{id}', 'sendNotificationSingle')->name('notification.single');
        Route::get('send-notification', 'showNotificationAllForm')->name('notification.all');
        Route::post('send-notification', 'sendNotificationAll')->name('notification.all.send');
        Route::get('notification-log/{id}', 'notificationLog')->name('notification.log');
    });

    // Blog
    Route::controller('BlogController')->prefix('blog')->name('blog.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('published', 'published')->name('published');
        Route::get('draft', 'draft')->name('draft');
        Route::get('create', 'create')->name('create');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('store/{id?}', 'store')->name('store');
        Route::post('status/{id}', 'status')->name('status');
        Route::post('pin/{id}', 'pin')->name('pin');
        Route::post('delete/{id}', 'delete')->name('delete');
        Route::get('check-slug/{id?}', 'checkSlug')->name('check.slug');
    });

    Route::controller('BlogCategoryController')->prefix('blog-category')->name('blog.category.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('store/{id?}', 'store')->name('store');
        Route::post('status/{id}', 'status')->name('status');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    // Newsletter Subscribers
    Route::controller('SubscriberController')->prefix('subscribers')->name('subscriber.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('export', 'export')->name('export');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    // Contact Messages
    Route::controller('ContactController')->prefix('contact')->name('contact.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('unread', 'unread')->name('unread');
        Route::get('replied', 'replied')->name('replied');
        Route::get('details/{id}', 'details')->name('details');
        Route::post('replied/{id}', 'markReplied')->name('mark.replied');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    // Reports
    Route::controller('ReportController')->prefix('report')->name('report.')->group(function () {
        Route::get('notification/history', 'notificationHistory')->name('notification.history');
        Route::get('email/detail/{id}', 'emailDetails')->name('email.details');
    });

    // User Manual
    Route::get('user-manual', 'ManualController@index')->name('manual');
});

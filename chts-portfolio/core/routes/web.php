<?php
use Illuminate\Support\Facades\Route;

Route::controller('SiteController')->group(function () {
    Route::get('work', 'work')->name('work');
    Route::get('team', 'team')->name('team');
    Route::get('blog', 'blog')->name('blog');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');
    Route::get('contact', 'contact')->name('contact');
    Route::post('contact', 'contactSubmit')->name('contact.submit');
    Route::post('subscribe', 'subscribe')->name('newsletter.subscribe');
    Route::get('privacy-policy', 'privacyPolicy')->name('privacy.policy');
    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');
    Route::get('sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('robots.txt', 'robots')->name('robots');

    Route::get('/', 'index')->name('home');
});

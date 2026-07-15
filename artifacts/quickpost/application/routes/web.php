<?php

use Illuminate\Support\Facades\Route;

Route::controller('CronController')->group(function () {
    Route::get('cron', 'cron')->name('cron');
    Route::get('cron/schedule-post', 'schedulePost')->name('cron.schedule.post');
});

// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->group(function () {
    Route::get('/', 'supportTicket')->name('ticket');
    Route::get('/new', 'openSupportTicket')->name('ticket.open');
    Route::post('/create', 'storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'replyTicket')->name('ticket.reply');
    Route::post('/close/{ticket}', 'closeTicket')->name('ticket.close');
    Route::get('/download/{ticket}', 'ticketDownload')->name('ticket.download');
});


Route::get('app/deposit/confirm/{hash}', 'Gateway\PaymentController@appDepositConfirm')->name('deposit.app.confirm');

Route::controller('SitemapController')->group(function () {
    Route::get('sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('robots.txt', 'robots')->name('robots');
});

Route::controller('ActionPlanController')->prefix('action-plan')->group(function () {
    Route::get('/', 'landing')->name('action-plan');
    Route::post('/submit', 'submit')->middleware('throttle:3,60')->name('action-plan.submit');
    Route::get('/download/{id}', 'download')->name('action-plan.download');
});

Route::controller('SiteController')->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit')->name('contact.submit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('pricing', 'pricing')->name('pricing');
    Route::get('features', 'features')->name('features');
    Route::get('features/{slug}/{id}', 'featureDetail')->name('feature.detail');
    Route::get('industries', 'industries')->name('industries');
    Route::get('faq', 'faq')->name('faq');
    Route::get('blog', 'blogs')->name('blogs');
    Route::get('blog/{slug}/{id}', 'blogDetails')->name('blog.details');
    Route::get('blog-search', 'blogSearch')->name('blog.search');


    Route::post('subscribers', 'subscribers')->name('subscribers');
    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');
    Route::get('maintenance-mode','maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});

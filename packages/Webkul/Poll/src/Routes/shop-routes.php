<?php

use Webkul\Poll\Http\Controllers\PollController;

Route::controller(PollController::class)->prefix('poll')->group(function () {
    // Static segments must come first: oauth/{provider}/{slug} or
    // email-login/{slug} would otherwise be swallowed by the {slug} view.
    Route::get('oauth/{provider}/callback', 'oauthCallback')->name('shop.poll.oauth_callback');

    // Throwaway X OAuth bisection page, local only — delete once X works.
    Route::get('oauth-debug', 'oauthDebug')->name('shop.poll.oauth_debug');

    Route::get('email-login/{slug}', 'emailLogin')->name('shop.poll.email_login');

    Route::get('oauth/{provider}/{slug}', 'oauthRedirect')->name('shop.poll.oauth_redirect');

    Route::get('{slug}', 'view')->name('shop.poll.view');

    Route::post('{slug}/send-code', 'sendCode')->name('shop.poll.send_code');

    Route::post('{slug}/check-code', 'checkCode')->name('shop.poll.check_code');

    Route::post('{slug}/vote', 'vote')->name('shop.poll.vote');
});

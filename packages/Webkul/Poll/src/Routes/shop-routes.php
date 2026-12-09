<?php

use Webkul\Poll\Http\Controllers\PollController;

Route::controller(PollController::class)->prefix('poll')->group(function () {
    // Callback must come first: oauth/{provider}/{slug} would swallow it.
    Route::get('oauth/{provider}/callback', 'oauthCallback')->name('shop.poll.oauth_callback');

    Route::get('oauth/{provider}/{slug}', 'oauthRedirect')->name('shop.poll.oauth_redirect');

    Route::get('{slug}', 'view')->name('shop.poll.view');

    Route::post('{slug}/send-code', 'sendCode')->name('shop.poll.send_code');

    Route::post('{slug}/check-code', 'checkCode')->name('shop.poll.check_code');

    Route::post('{slug}/vote', 'vote')->name('shop.poll.vote');
});

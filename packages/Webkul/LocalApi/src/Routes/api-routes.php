<?php

use Webkul\LocalApi\Http\Controllers\LocalApiController;

Route::controller(LocalApiController::class)->group(function () {
    Route::get('config/{key}', 'getConfig')->where('key', '[a-zA-Z0-9._]+');
    Route::post('config', 'setConfig');
    Route::post('cache/clear', 'clearCache');

    Route::get('polls', 'polls');
    Route::post('polls', 'createPoll');
    Route::get('polls/{id}/votes', 'pollVotes');
    Route::post('polls/{id}/upload', 'uploadPollImage');
    Route::post('media/upload', 'uploadMedia');

    Route::get('cms/pages', 'cmsPages');
    Route::get('cms/pages/{urlKey}', 'cmsPage');
    Route::put('cms/pages/{urlKey}', 'updateCmsPage');

    Route::get('themes', 'themes');
    Route::post('themes', 'createTheme');
    Route::put('themes/{id}', 'updateTheme');
    Route::put('polls/{id}', 'updatePoll');
    Route::delete('polls/{id}', 'deletePoll');

    Route::get('templates', 'templates');
    Route::get('campaigns', 'campaigns');
    Route::put('campaigns/{id}', 'updateCampaign');
    Route::post('campaigns/setup', 'setupCampaign');
    Route::post('campaigns/run', 'runCampaigns');
    Route::post('mail/send', 'sendMail');

    Route::get('customers', 'customers');
    Route::get('subscribers', 'subscribers');
    Route::post('subscribers', 'createSubscriber');
    Route::delete('subscribers/{id}', 'deleteSubscriber');

    Route::get('orders', 'orders');
    Route::get('orders/{id}', 'order');

    Route::get('shipments/last', 'lastShipment');
    Route::get('shipments/check/{trackNumber}', 'checkTrackNumber');
    Route::get('shipments/{id}', 'shipment');
    Route::get('shipments', 'shipments');
});

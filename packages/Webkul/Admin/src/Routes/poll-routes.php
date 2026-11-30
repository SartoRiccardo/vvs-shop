<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\Poll\PollController;

/**
 * Poll routes.
 */
Route::controller(PollController::class)->prefix('polls')->group(function () {
    Route::get('/', 'index')->name('admin.polls.index');

    Route::get('create', 'create')->name('admin.polls.create');

    Route::post('create', 'store')->name('admin.polls.store');

    Route::get('edit/{id}', 'edit')->name('admin.polls.edit');

    Route::put('edit/{id}', 'update')->name('admin.polls.update');

    Route::delete('edit/{id}', 'delete')->name('admin.polls.delete');

    Route::post('mass-delete', 'massDelete')->name('admin.polls.mass_delete');
});

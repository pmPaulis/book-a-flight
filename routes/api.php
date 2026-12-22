<?php

use ProcessMaker\Package\BookAFlight\Http\Controllers\BookAFlightController;

Route::group(['middleware' => ['auth:api', 'bindings']], function () {
    Route::get('admin/book-a-flight/fetch', [BookAFlightController::class, 'fetch'])
        ->name('package.book-a-flight.fetch');
    Route::apiResource('admin/book-a-flight', BookAFlightController::class);
});

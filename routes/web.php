<?php

use ProcessMaker\Package\BookAFlight\Http\Controllers\BookAFlightController;

Route::group(['middleware' => ['auth']], function () {
    Route::get('admin/book-a-flight', [BookAFlightController::class, 'index'])
        ->name('package.book-a-flight.index');
    Route::get('book-a-flight', [BookAFlightController::class, 'index'])
        ->name('package.book-a-flight.tab.index');
});

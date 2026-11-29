<?php

use App\Http\Controllers\Api\V1\Public\DestinationController;
use App\Http\Controllers\Api\V1\Public\PackageController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->group(function () {

    Route::middleware('throttle:public-api')->name('public.')->group(function () {
        Route::controller(DestinationController::class)->group(function () {
            Route::get('countries', 'getCountries')->name('countries');
        });


        Route::controller(PackageController::class)->group(function () {
            Route::get('packages', 'getPackages')->name('packages');
            Route::get('packages/groups', 'getGroupedPackage')->name('packages.group');
        });
    });
});

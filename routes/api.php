<?php

use App\Http\Controllers\Api\Admin\Badge\V1\BadgeController;
use App\Http\Controllers\Api\Admin\Destination\V1\DestinationController;
use App\Http\Controllers\Api\Admin\Tour\V1\TourController;
use App\Http\Controllers\Api\V1\Public\PackageController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->name('api.v1.')->group(function () {

    Route::middleware('throttle:countries')->group(function () {
        Route::get('countries', [DestinationController::class, 'getCountries']);
    });

    Route::middleware('throttle:packages')->group(function () {
        Route::get('packages', [PackageController::class, 'getPackages']);
        Route::get('packages/groups', [PackageController::class, 'getGroupedPackage']);
    });


    // ADMIN
    Route::middleware('ensureAdminAuth')->group(function () {
        Route::controller(TourController::class)->prefix('tours')->group(function () {
            Route::post('/store', 'store')->name('tours.store')->middleware('throttle:tours');
            Route::post('/{tour}/update', 'update')->name('tours.update')->middleware('throttle:tours');
        });



        Route::controller(DestinationController::class)->group(function () {
            Route::get('/destinations/search', 'searchDestination')->name('destinations.search')->middleware('throttle:destinations');
        });

        Route::controller(BadgeController::class)->group(function () {
            Route::get('/badges/search', 'searchBadges')->name('badges.search')->middleware('throttle:badges');
        });
    });
});

<?php

use App\Http\Controllers\Api\Admin\Tour\V1\TourController;
use App\Http\Controllers\Api\V1\Public\DestinationController;
use App\Http\Controllers\Api\V1\Public\PackageController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->group(function () {

    Route::middleware('throttle:countries')->group(function () {
        Route::get('countries', [DestinationController::class, 'getCountries']);
    });

    Route::middleware('throttle:packages')->group(function () {
        Route::get('packages', [PackageController::class, 'getPackages']);
        Route::get('packages/groups', [PackageController::class, 'getGroupedPackage']);
    });


    // ADMIN
    Route::middleware(['ensureAdminAuth', 'throttle:tours'])->group(function () {
        Route::controller(TourController::class)->group(function () {
            Route::post('/store', 'storeOverview')->name('api.v1.tours.store');
        });
    });
});

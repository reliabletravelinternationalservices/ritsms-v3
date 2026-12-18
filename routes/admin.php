<?php

use App\Http\Controllers\Admin\AccountAccessController;
use App\Http\Controllers\Admin\AccountForgotPassword;
use App\Http\Controllers\Admin\Booking\BookingManagementController;
use App\Http\Controllers\Admin\Client\ClientManagementController;
use App\Http\Controllers\Admin\Client\CreateClientController;
use App\Http\Controllers\Admin\Client\DeleteClientController;
use App\Http\Controllers\Admin\Client\EditClientController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Destination\CreateDestinationController;
use App\Http\Controllers\Admin\Destination\CreateLocationController;
use App\Http\Controllers\Admin\Destination\DeleteDestinationController;
use App\Http\Controllers\Admin\Destination\DeleteLocationController;
use App\Http\Controllers\Admin\Destination\EditDestinationController;
use App\Http\Controllers\Admin\Destination\EditLocationController;
use App\Http\Controllers\Admin\Destination\ServiceCountryController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\Inquiry\ClientsInquiryController;
use App\Http\Controllers\Admin\Inquiry\InquiryDetailController;
use App\Http\Controllers\Admin\Log\ActivityLogController;
use App\Http\Controllers\Admin\Package\CreatePackageController;
use App\Http\Controllers\Admin\Package\CreatePackageGroupController;
use App\Http\Controllers\Admin\Package\DeletePackageController;
use App\Http\Controllers\Admin\Package\DeletePackageGroupController;
use App\Http\Controllers\Admin\Package\EditPackageController;
use App\Http\Controllers\Admin\Package\EditPackageGroupController;
use App\Http\Controllers\Admin\Package\FeaturePackageGroupController;
use App\Http\Controllers\Admin\Package\PackageDetailsController;
use App\Http\Controllers\Admin\Package\PackageGroupDisplayController;
use App\Http\Controllers\Admin\Package\PackageGroupPinController;
use App\Http\Controllers\Admin\Package\PackageImageController;
use App\Http\Controllers\Admin\Package\ServicePackageController;
use App\Http\Controllers\Admin\Package\UpdateTravelBatchController;
use App\Http\Controllers\Admin\Quotation\CreateQuotationController;
use App\Http\Controllers\Admin\Quotation\DeleteQuotationController;
use App\Http\Controllers\Admin\Quotation\EditQuotationController;
use App\Http\Controllers\Admin\Quotation\QuotationManagementController;
use App\Http\Controllers\Admin\Quotation\ViewQuotationController;
use App\Http\Controllers\Admin\Tour\CreateTourController;
use App\Http\Controllers\Admin\Tour\DeleteTourController;
use App\Http\Controllers\Admin\Tour\EditAssetController;
use App\Http\Controllers\Admin\Tour\EditHotelAccommodationController;
use App\Http\Controllers\Admin\Tour\EditItineraryController;
use App\Http\Controllers\Admin\Tour\EditScheduleController;
use App\Http\Controllers\Admin\Tour\EditTourController;
use App\Http\Controllers\Admin\Tour\TourManagementController;
use App\Http\Controllers\Admin\Tour\ViewTourController;
use App\Http\Controllers\Admin\User\AdminAccountDetailController;
use App\Http\Controllers\Admin\User\AdminManagementController;
use App\Http\Controllers\Admin\User\CreateAdminAccountController;
use App\Http\Controllers\Admin\User\DeleteAdminAccountController;
use App\Http\Controllers\Admin\User\EditAdminAccountController;
use App\Http\Controllers\Admin\User\VerifyAdminEmailController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| ADMIN DOMAIN
|--------------------------------------------------------------------------
|
| Local:
| admin.reliabletravel.test
|
| Production:
| admin.reliabletravel.com
|
*/


Route::domain(config('domain.admin'))->group(function () {


    /*
    |--------------------------------------------------------------------------
    | Admin REDIRECT
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Protected Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware(['ensureAuth'])->group(function () {

        Route::name('admin.')->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | Inbox
            |--------------------------------------------------------------------------
            */

            Route::prefix('inbox')->controller(InboxController::class)->group(function () {
                Route::get('/', 'index')->name('inbox');
            });

            /*
            |--------------------------------------------------------------------------
            | Quotations
            |--------------------------------------------------------------------------
            */

            Route::prefix('quotations')->group(function () {
                Route::controller(QuotationManagementController::class)->group(function () {
                    Route::get('/', 'index')->name('quotations');
                });

                Route::controller(CreateQuotationController::class)->group(function () {
                    Route::get('/create', 'create')->name('quotations.create');
                    Route::post('/store', 'store')->name('quotations.store');
                });


                Route::controller(ViewQuotationController::class)->group(function () {
                    Route::get('/view/{slug}', 'view')->name('quotations.view');
                    Route::get('/view/pdf/{slug}', 'downloadPdf')->name('quotations.pdf');
                });

                Route::controller(EditQuotationController::class)->group(function () {
                    Route::get('/edit/{slug}', 'edit')->name('quotations.edit');
                    Route::put('/update/{quotation}', 'update')->name('quotations.update');
                    Route::put('/status/{quotation}', 'status')->name('quotations.update.status');
                });

                Route::controller(DeleteQuotationController::class)->group(function () {
                    Route::delete('/delete/{quotation}', 'delete')->name('quotations.delete');
                    Route::delete('/destroy/{quotation}', 'destroy')->name('quotations.destroy');
                });
            });

            /*
            |--------------------------------------------------------------------------
            | Tours
            |--------------------------------------------------------------------------
            */

            Route::prefix('tours')->group(function () {

                Route::name('tours.')->group(function () {

                    Route::controller(CreateTourController::class)->group(function () {
                        Route::get('/create', 'index')->name('create.index');
                        Route::post('/store', 'store')->name('create.store');
                    });

                    Route::controller(EditTourController::class)->group(function () {
                        Route::get('{tour}/edit', 'index')->name('edit.index');
                        Route::post('{tour}/update', 'update')->name('edit.update');
                    });

                    Route::controller(DeleteTourController::class)->group(function () {
                        Route::put('/restore/{tour}', 'restore')->name('restore')->withTrashed();
                        Route::delete('/delete/{tour}', 'delete')->name('delete');
                        Route::delete('/destroy/{tour}', 'destroy')->name('destroy')->withTrashed();
                    });

                    Route::controller(ViewTourController::class)->group(function () {
                        Route::get('{tour}/view', 'index')->name('view.index');
                        Route::patch('{tour}/status', 'statusUpdate')->name('status.update');
                    });


                    Route::controller(TourManagementController::class)->group(function () {
                        Route::get('/', 'index')->name('index');
                    });



                    Route::prefix('{tour}/itinerary')->group(function () {
                        Route::controller(EditItineraryController::class)->group(function () {
                            Route::get('/edit', 'index')->name('itinerary.edit.index');
                            Route::put('/update', 'update')->name('itinerary.edit.update');
                        });
                    });

                    Route::prefix('{tour}/assets')->group(function () {
                        Route::controller(EditAssetController::class)->group(function () {
                            Route::get('/edit', 'index')->name('assets.edit.index');
                            Route::post('/update', 'update')->name('assets.edit.update');
                        });
                    });

                    Route::prefix('{tour}/hotels')->group(function () {
                        Route::controller(EditHotelAccommodationController::class)->group(function () {
                            Route::get('/edit', 'index')->name('hotels.edit.index');
                            Route::post('/update', 'update')->name('hotels.edit.update');
                        });
                    });

                    Route::prefix('{tour}/schedules')->group(function () {
                        Route::controller(EditScheduleController::class)->group(function () {
                            Route::get('/edit', 'index')->name('schedules.edit.index');
                            Route::post('/update', 'update')->name('schedules.edit.update');
                        });
                    });
                });
            });

            /*
            |--------------------------------------------------------------------------
            | BOOKINGS
            |--------------------------------------------------------------------------
        */

            Route::prefix('bookings')->group(function () {

                Route::controller(BookingManagementController::class)->group(function () {
                    Route::get('/', 'index')->name('bookings');
                });
            });

            /*
            |--------------------------------------------------------------------------
            | CLIENTS
            |--------------------------------------------------------------------------
        */

            Route::prefix('clients')->group(function () {

                Route::controller(CreateClientController::class)->group(function () {
                    Route::get('/create', 'create')->name('clients.create');
                    Route::post('/store', 'store')->name('clients.store');
                });

                Route::controller(EditClientController::class)->group(function () {
                    Route::get('{slug}/edit', 'edit')->name('clients.edit');
                    Route::put('{client}/update', 'update')->name('clients.update');
                });

                Route::controller(DeleteClientController::class)->group(function () {
                    Route::delete('{client}/delete', 'delete')->name('clients.delete');
                    Route::delete('{client}/destroy', 'destroy')->name('clients.destroy');
                });

                Route::controller(ClientManagementController::class)->group(function () {
                    Route::get('/', 'index')->name('clients');
                });
            });
        });

        /*
        |--------------------------------------------------------------------------
        | Packages
        |--------------------------------------------------------------------------
        */

        Route::prefix('packages')->group(function () {

            Route::get('/', [ServicePackageController::class, 'index'])
                ->name('admin.packages');

            Route::get('/{id}/details', [PackageDetailsController::class, 'index'])
                ->name('admin.packages.details');

            Route::get('/create', [CreatePackageController::class, 'index'])
                ->name('admin.packages.create');

            Route::post('/store', [CreatePackageController::class, 'store'])
                ->name('admin.packages.store');

            Route::get('/edit/{id}', [EditPackageController::class, 'index'])
                ->name('admin.packages.edit');

            Route::put('/update/{id}', [EditPackageController::class, 'update'])
                ->name('admin.packages.update');

            Route::delete('/destroy/{id}', [DeletePackageController::class, 'destroy'])
                ->name('admin.packages.destroy');

            Route::prefix('images')->group(function () {

                Route::post('/store/{id}', [PackageImageController::class, 'store'])
                    ->name('admin.packages.images.store');

                Route::put('/update/{id}', [PackageImageController::class, 'update'])
                    ->name('admin.packages.images.update');
            });

            Route::prefix('{id}/travelBatches')->group(function () {

                Route::get('/create', [UpdateTravelBatchController::class, 'create'])
                    ->name('admin.packages.batches.create');

                Route::post('/store', [UpdateTravelBatchController::class, 'store'])
                    ->name('admin.packages.batches.store');

                Route::get('/{scheduleId}/edit', [UpdateTravelBatchController::class, 'edit'])
                    ->name('admin.packages.batches.edit');

                Route::put('/{scheduleId}', [UpdateTravelBatchController::class, 'update'])
                    ->name('admin.packages.batches.update');

                Route::delete('/{scheduleId}', [UpdateTravelBatchController::class, 'destroy'])
                    ->name('admin.packages.batches.destroy');
            });
        });

        /*
        |--------------------------------------------------------------------------
        | Package Groups
        |--------------------------------------------------------------------------
        */

        Route::prefix('packageGroups')->group(function () {

            Route::get('/', [PackageGroupDisplayController::class, 'index'])
                ->name('admin.packages.groups');

            Route::get('/create', [CreatePackageGroupController::class, 'index'])
                ->name('admin.packages.groups.create');

            Route::post('/store', [CreatePackageGroupController::class, 'store'])
                ->name('admin.packages.groups.store');

            Route::get('/edit/{id}', [EditPackageGroupController::class, 'index'])
                ->name('admin.packages.groups.edit');

            Route::put('/update/{id}', [EditPackageGroupController::class, 'update'])
                ->name('admin.packages.groups.update');

            Route::put('/feature/{id}', [FeaturePackageGroupController::class, 'toggle'])
                ->name('admin.packages.groups.feature');

            Route::delete('/destroy/{id}', [DeletePackageGroupController::class, 'destroy'])
                ->name('admin.packages.groups.destroy');

            Route::get('/pin/{id}', [PackageGroupPinController::class, 'index'])
                ->name('admin.packages.groups.pin');

            Route::put('/pin/update/{id}', [PackageGroupPinController::class, 'update'])
                ->name('admin.packages.groups.pin.update');
        });

        /*
        |--------------------------------------------------------------------------
        | Destinations
        |--------------------------------------------------------------------------
        */

        Route::prefix('destinations')->group(function () {

            Route::get('/', [ServiceCountryController::class, 'index'])
                ->name('admin.destinations');

            Route::get('/{id}/details', [ServiceCountryController::class, 'show'])
                ->name('admin.destinations.details');

            Route::get('/create', [CreateDestinationController::class, 'index'])
                ->name('admin.destinations.create');

            Route::post('/store', [CreateDestinationController::class, 'store'])
                ->name('admin.destinations.store');

            Route::get('/edit/{id}', [EditDestinationController::class, 'index'])
                ->name('admin.destinations.edit');

            Route::put('/update/{id}', [EditDestinationController::class, 'update'])
                ->name('admin.destinations.update');

            Route::delete('/destroy/{id}', [DeleteDestinationController::class, 'destroy'])
                ->name('admin.destinations.destroy');

            Route::prefix('{destID}/locations')->group(function () {

                Route::get('/create', [CreateLocationController::class, 'index'])
                    ->name('admin.destinations.locations.create');

                Route::post('/store', [CreateLocationController::class, 'store'])
                    ->name('admin.destinations.locations.store');

                Route::get('/edit/{id}', [EditLocationController::class, 'index'])
                    ->name('admin.destinations.locations.edit');

                Route::put('/update/{id}', [EditLocationController::class, 'update'])
                    ->name('admin.destinations.locations.update');

                Route::delete('/destroy/{id}', [DeleteLocationController::class, 'destroy'])
                    ->name('admin.destinations.locations.destroy');
            });
        });

        /*
        |--------------------------------------------------------------------------
        | Inquiries
        |--------------------------------------------------------------------------
        */

        Route::prefix('inquiries')->group(function () {

            Route::get('/', [ClientsInquiryController::class, 'index'])
                ->name('admin.inquiries');

            Route::get('/{id}/details', [InquiryDetailController::class, 'index'])
                ->name('admin.inquiries.details');

            Route::patch('/{id}/patch', [ClientsInquiryController::class, 'patch'])
                ->name('admin.inquiries.status.update');

            Route::delete('/destroy/{id}', [ClientsInquiryController::class, 'destroy'])
                ->name('admin.inquiries.destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        Route::prefix('users')->group(function () {

            Route::prefix('admins')->group(function () {

                Route::get('/', [AdminManagementController::class, 'index'])
                    ->name('admin.users.admins');

                Route::get('/create', [CreateAdminAccountController::class, 'index'])
                    ->name('admin.users.admins.create');

                Route::post('/store', [CreateAdminAccountController::class, 'store'])
                    ->name('admin.users.admins.store');

                Route::delete('/destroy/{id}', [DeleteAdminAccountController::class, 'destroy'])
                    ->name('admin.users.admins.destroy');

                Route::get('/details/{id}', [AdminAccountDetailController::class, 'index'])
                    ->name('admin.users.admins.details');

                Route::patch('/details/{id}/update', [AdminAccountDetailController::class, 'update'])
                    ->name('admin.users.admins.details.update');

                Route::get('/details/{id}/edit', [EditAdminAccountController::class, 'edit'])
                    ->name('admin.users.admins.edit');

                Route::put('/details/{id}/update', [EditAdminAccountController::class, 'update'])
                    ->name('admin.users.admins.update');
            });

            // Route::prefix('clients')->group(function () {

            //     Route::get('/', [ClientManagementController::class, 'index'])
            //         ->name('admin.users.clients');
            // });
        });

        /*
        |--------------------------------------------------------------------------
        | Bookings
        |--------------------------------------------------------------------------
        */

        Route::prefix('bookings')->group(function () {

            Route::get('/', [BookingManagementController::class, 'index'])
                ->name('admin.bookings');
        });

        /*
        |--------------------------------------------------------------------------
        | Activity Logs
        |--------------------------------------------------------------------------
        */

        Route::prefix('logs')->group(function () {

            Route::get('/', [ActivityLogController::class, 'index'])
                ->name('admin.logs');
        });

        /*
        |--------------------------------------------------------------------------
        | Email Verification
        |--------------------------------------------------------------------------
        */

        Route::post('/verify/email', [VerifyAdminEmailController::class, 'send'])
            ->name('admin.verify.email.send');
    });

    /*
    |--------------------------------------------------------------------------
    | Public Admin Account Routes
    |--------------------------------------------------------------------------
    |
    | These are accessible without adminAuth.
    |
    */

    Route::get('/verify/{hash}', [VerifyAdminEmailController::class, 'verify'])
        ->name('admin.verification.verify');

    Route::get('/access_restricted', [AccountAccessController::class, 'index'])
        ->name('admin.access.denied');

    Route::get('/forgot-password', [AccountForgotPassword::class, 'forgotAdminPassword'])
        ->name('admin.forgot.password');

    Route::post('/forgot-password', [AccountForgotPassword::class, 'sendAdminPasswordResetLink'])
        ->name('admin.forgot.password.send');

    Route::get('/reset-password/{token}', [AccountForgotPassword::class, 'createAdminPasswordResetForm'])
        ->name('admin.forgot.password.reset');

    Route::post('/reset-password', [AccountForgotPassword::class, 'resetAdminPassword'])
        ->name('admin.password.store');
});

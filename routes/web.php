<?php

use Contensio\RealEstate\Http\Controllers\Admin\ListingController as AdminListingController;
use Contensio\RealEstate\Http\Controllers\Admin\SettingsController;
use Contensio\RealEstate\Http\Controllers\Frontend\ListingController as PublicListingController;
use Illuminate\Support\Facades\Route;

// Admin routes

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->group(function () {

        Route::get('/real-estate',                 [AdminListingController::class, 'index'])  ->name('contensio-real-estate.index');
        Route::get('/real-estate/create',          [AdminListingController::class, 'create']) ->name('contensio-real-estate.create');
        Route::post('/real-estate',                [AdminListingController::class, 'store'])  ->name('contensio-real-estate.store');
        Route::get('/real-estate/{id}/edit',       [AdminListingController::class, 'edit'])   ->name('contensio-real-estate.edit');
        Route::put('/real-estate/{id}',            [AdminListingController::class, 'update']) ->name('contensio-real-estate.update');
        Route::delete('/real-estate/{id}',         [AdminListingController::class, 'destroy'])->name('contensio-real-estate.destroy');
        Route::delete('/real-estate/{id}/images/{imageId}', [AdminListingController::class, 'deleteImage'])
            ->name('contensio-real-estate.images.destroy');

        Route::get('/settings/real-estate',  [SettingsController::class, 'index'])->name('contensio-real-estate.settings');
        Route::post('/settings/real-estate', [SettingsController::class, 'save']) ->name('contensio-real-estate.settings.save');
    });

// Public routes

Route::middleware('web')->group(function () {
    Route::get('/real-estate',                 [PublicListingController::class, 'index'])  ->name('contensio-real-estate.public.index');
    Route::get('/real-estate/{slug}',          [PublicListingController::class, 'show'])   ->name('contensio-real-estate.public.show');
    Route::post('/real-estate/{slug}/inquiry', [PublicListingController::class, 'inquiry'])->name('contensio-real-estate.public.inquiry');
});

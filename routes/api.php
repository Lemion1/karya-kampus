<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\PublicationController as V1PublicationController;
use App\Http\Controllers\Api\V2\PublicationController as V2PublicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(['throttle:api', 'api.version:1.0,true'])
    ->group(function (): void {
        Route::post('/login', [AuthController::class, 'login'])->name('api.v1.login');

        Route::get('/publications', [V1PublicationController::class, 'index'])->name('api.v1.publications.index');
        Route::get('/publications/{publication}', [V1PublicationController::class, 'show'])->name('api.v1.publications.show');

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::post('/logout', [AuthController::class, 'logout'])->name('api.v1.logout');
            Route::get('/user', [AuthController::class, 'user'])->name('api.v1.user');

            Route::apiResource('publications', V1PublicationController::class)
                ->except(['index', 'show'])
                ->names('api.v1.publications');

            Route::apiSingleton('profile', ProfileController::class)->names('api.v1.profile');
        });
    });

Route::prefix('v2')
    ->middleware(['throttle:api', 'api.version:2.0,false'])
    ->group(function (): void {
        Route::apiResource('publications', V2PublicationController::class)
            ->only(['index', 'show'])
            ->names('api.v2.publications');
    });

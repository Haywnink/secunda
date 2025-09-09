<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\OrganizationController;
use App\Http\Controllers\API\BuildingController;
use App\Http\Controllers\API\ActivityController;

Route::middleware('api.key')->group(function () {
    Route::get('/buildings', [BuildingController::class, 'index']);

    Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::get('/organizations/search', [OrganizationController::class, 'searchByName']);
    Route::get('/organizations/near', [OrganizationController::class, 'nearby']);
    Route::get('/organizations/{id}', [OrganizationController::class, 'show']);

    Route::get('/activities/{activity}/organizations', [ActivityController::class, 'organizationsByActivity']);
});






<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\EmergencyConversationController;
use App\Http\Controllers\Api\GenericController;
use App\Http\Controllers\Api\OthersController;
use App\Http\Controllers\Api\StateController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\VehicleModelController;
use App\Http\Controllers\Api\VehicleTypeController;
use App\Http\Controllers\Api\VehicleWorkController;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post'], '/states-list', [StateController::class, 'index'])->name('states.list');
Route::get('/states', [StateController::class, 'index'])->name('states.index');

Route::prefix('generic')->group(function () {
    Route::match(['get', 'post'], '/app-policy', [GenericController::class, 'appPolicy'])->name('generic.app-policy');
});

Route::prefix('others')->group(function () {
    Route::get('/banners', [OthersController::class, 'banners'])->name('others.banners');
    Route::post('/emergency-services', [OthersController::class, 'emergencyServices'])->name('others.emergency-services');
    Route::post('/services', [OthersController::class, 'services'])->name('others.services');
});

Route::prefix('auth')->group(function () {
    Route::post('/signup', [AuthController::class, 'signup']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->name('auth.refresh');
    Route::post('/refresh', [AuthController::class, 'refreshToken']);

    Route::middleware('jwt.auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
    });
});

Route::middleware('jwt.auth')->group(function () {
    Route::get('/user', [AuthController::class, 'me'])->name('user.profile');
    Route::apiResource('/vehicles', VehicleController::class);
    Route::apiResource('/user/vehicles', VehicleController::class)->names('user.vehicles');

    Route::prefix('vehicle')->group(function () {
        Route::match(['get', 'post'], '/vehicle-types-list', [VehicleTypeController::class, 'index'])->name('vehicle-types.list');
        Route::get('/vehicle-types', [VehicleTypeController::class, 'index'])->name('vehicle-types.index');

        Route::match(['get', 'post'], '/brands-list', [BrandController::class, 'index'])->name('brands.list');
        Route::get('/vehicle-brands', [BrandController::class, 'index'])->name('brands.index');

        Route::match(['get', 'post'], '/vehicle-models-list', [VehicleModelController::class, 'index'])->name('vehicle-models.list');
        Route::get('/vehicle-models', [VehicleModelController::class, 'index'])->name('vehicle-models.index');

        Route::match(['get', 'post'], '/add-info', [VehicleWorkController::class, 'store'])->name('vehicle.add-info');
        Route::match(['get', 'post'], '/info-types', [VehicleWorkController::class, 'infoTypes'])->name('vehicle.info-types');
        Route::match(['get', 'post'], '/info-list', [VehicleWorkController::class, 'infoList'])->name('vehicle.info-list');
        Route::match(['get', 'post'], '/info-details', [VehicleWorkController::class, 'infoDetails'])->name('vehicle.info-details');
        Route::match(['get', 'post'], '/update-info-status', [VehicleWorkController::class, 'updateStatus'])->name('vehicle.update-info-status');
        Route::match(['get', 'post'], '/work-types-list', [VehicleWorkController::class, 'types'])->name('vehicle.work-types.list');
        Route::get('/work-types', [VehicleWorkController::class, 'types'])->name('vehicle.work-types.index');
        Route::get('/works', [VehicleWorkController::class, 'index'])->name('vehicle.works.index');
    });

    Route::prefix('emergency')->group(function () {
        Route::get('/conversation', [EmergencyConversationController::class, 'show'])->name('emergency.conversation.show');
        Route::post('/conversation/messages', [EmergencyConversationController::class, 'sendMessage'])->name('emergency.conversation.messages');
        Route::get('/quick-prompts', [EmergencyConversationController::class, 'quickPrompts'])->name('emergency.quick-prompts');
        Route::delete('/conversation', [EmergencyConversationController::class, 'destroy'])->name('emergency.conversation.destroy');
    });
});

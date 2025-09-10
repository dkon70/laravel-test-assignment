<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaDataController;
use App\Http\Controllers\UserAddressesController;

Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/dadata/suggestions', [DaDataController::class, 'getSuggestions'])->name('dadata.suggestions');
    Route::post('/user/addresses', [UserAddressesController::class, 'saveAddress'])->name('address.save');
    Route::get('/user/addresses', [UserAddressesController::class, 'getUserAddresses'])->name('address.list');
    Route::delete('/user/addresses/{id}', [UserAddressesController::class, 'deleteAddress'])->name('address.address-delete');
});

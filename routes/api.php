<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaDataController;
use App\Http\Controllers\AddressController;

Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/dadata/suggestions', [DaDataController::class, 'getSuggestions'])->name('dadata.suggestions');
    Route::post('/address', [AddressController::class, 'saveAddress'])->name('address.save');
    Route::get('/address', [AddressController::class, 'getUserAddresses'])->name('address.list');
    Route::delete('/address/{id}', [AddressController::class, 'deleteAddress'])->name('address.address-delete');
});

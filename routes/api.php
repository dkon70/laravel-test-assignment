<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaDataController;
use App\Http\Controllers\AddressController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/dadata/suggestions', [DaDataController::class, 'getSuggestions'])->middleware('auth:sanctum');

Route::post('/address', [AddressController::class, 'saveAddress'])->middleware('auth:sanctum');
Route::get('/address', [AddressController::class, 'getUserAddresses'])->middleware('auth:sanctum');

<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('main');
})->name('home')->middleware('auth:sanctum');

Route::get('/login', function () {
   return Inertia::render('login');
})->name('login')->middleware('guest');

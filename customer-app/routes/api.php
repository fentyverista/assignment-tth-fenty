<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerTTHController;
use App\Http\Controllers\CustomerTTHDetailController;
use App\Http\Controllers\MobileConfigController;

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customerstth', [CustomerTTHController::class, 'index']);
Route::get('/customerstthdetail', [CustomerTTHDetailController::class, 'index']);
Route::get('/mobileconfig', [MobileConfigController::class, 'index']);

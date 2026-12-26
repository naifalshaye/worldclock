<?php

use Illuminate\Support\Facades\Route;
use Naif\WorldClock\Http\Controllers\WorldClockController;

/*
|--------------------------------------------------------------------------
| Card API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the CardServiceProvider behind the "nova:api"
| middleware group (authenticated Nova users that pass the viewNova gate).
|
*/

Route::post('/get_times', [WorldClockController::class, 'getTimes']);

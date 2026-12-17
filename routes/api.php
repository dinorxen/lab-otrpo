<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CountryApiController;
use App\Http\Controllers\Api\HistoricalFactApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('/countries', [CountryApiController::class, 'index'])
    ->middleware('auth:api');

Route::post('/countries', [CountryApiController::class, 'store'])
    ->middleware('auth:api');

Route::put('/countries/{country}', [CountryApiController::class, 'update'])
    ->middleware('auth:api');

Route::get('/countries/{country}', [CountryApiController::class, 'show'])
    ->middleware('auth:api');

Route::get('/historical-facts', [HistoricalFactApiController::class, 'index'])
    ->middleware('auth:api');

Route::get('/historical-facts/{historicalFact}', [HistoricalFactApiController::class, 'show'])
    ->middleware('auth:api');

Route::post('/historical-facts', [HistoricalFactApiController::class, 'store'])
    ->middleware('auth:api');

Route::put('/historical-facts/{historicalFact}', [HistoricalFactApiController::class, 'update'])
    ->middleware('auth:api');
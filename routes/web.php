<?php

use App\Http\Controllers\CountryController;
use App\Http\Controllers\HistoricalFactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\FeedController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('countries.index');
});

Route::get('/dashboard', fn () => redirect()->route('countries.index'));

Route::middleware('auth')->group(function () {
    Route::get('/feed', [FeedController::class, 'index'])
        ->name('feed.index');    

    Route::post('/users/{user:username}/friends',
        [FriendController::class, 'store']
    )->name('friends.store');

    Route::delete('/users/{user:username}/friends',
        [FriendController::class, 'destroy']
    )->name('friends.destroy');
    Route::get('/countries/trashed',
        [CountryController::class, 'trashed']
    )->name('countries.trashed');

    Route::post('/countries/trashed/bulk', [CountryController::class, 'bulkTrash'])
        ->name('countries.trashed.bulk');

    Route::patch('/countries/{id}/restore',
        [CountryController::class, 'restore']
    )->name('countries.restore');

    Route::delete('/countries/{id}/force-delete',
        [CountryController::class, 'forceDelete']
    )->name('countries.force-delete');

    Route::post('/profile/token', [ProfileController::class, 'createToken'])
        ->name('profile.token');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/countries/check-name', [CountryController::class, 'checkName'])
        ->name('countries.check-name');

    Route::resource('countries', CountryController::class)
        ->except(['index', 'show']);

    Route::resource(
        'countries.historical-facts',
        HistoricalFactController::class
    )
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->scoped(['historical_fact' => 'id']);
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/id/{user}/countries', [UserController::class, 'countries'])
        ->whereNumber('user')->name('users.countries.id');

    Route::get('/users/{user:username}/countries', [UserController::class, 'countries'])
        ->name('users.countries');
});

Route::resource('countries', CountryController::class)
    ->only(['index', 'show']);

require __DIR__.'/auth.php';

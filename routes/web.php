<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Tour Routes
Route::prefix('tours')->name('tours.')->group(function () {
    Route::get('/', [TourController::class, 'index'])->name('index');
    Route::get('/north-west-discovery', [TourController::class, 'northWest'])->name('north-west');
    Route::get('/desert-safari', [TourController::class, 'desertSafari'])->name('desert-safari');
    Route::get('/city-sightseeing', [TourController::class, 'citySightseeing'])->name('city-sightseeing');
    Route::get('/doha-city-guide', [TourController::class, 'dohaGuide'])->name('doha-guide');
});

// Activity Routes
Route::prefix('activities')->name('activities.')->group(function () {
    Route::get('/', [ActivityController::class, 'index'])->name('index');
    Route::get('/al-zubara-fort', [ActivityController::class, 'zubaraFort'])->name('zubara-fort');
    Route::get('/camel-riding', [ActivityController::class, 'camelRiding'])->name('camel-riding');
    Route::get('/falcon-hunting', [ActivityController::class, 'falconHunting'])->name('falcon-hunting');
    Route::get('/museum', [ActivityController::class, 'museum'])->name('museum');
});

// Transfer Routes
Route::prefix('transfers')->name('transfers.')->group(function () {
    Route::get('/', [TransferController::class, 'index'])->name('index');
    Route::get('/airport', [TransferController::class, 'airport'])->name('airport');
    Route::get('/port-cruise', [TransferController::class, 'portCruise'])->name('port-cruise');
    Route::get('/event', [TransferController::class, 'event'])->name('event');
    Route::get('/group', [TransferController::class, 'group'])->name('group');
});

// Event Routes
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{id}', [EventController::class, 'show'])->name('show');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

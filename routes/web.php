<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\ProfileController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CalendarController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Route::get('/dashboard', 'App\Http\Controllers\DashboardController@create')->name('dashboard.create');

// Route::post('/dashboard', 'App\Http\Controllers\DashboardController@store')->name('dashboard.store');

Route::resource('dashboard', DashboardController::class);
// Route::get('index, 'DashboardController@index');



// Authenticated routes
Route::middleware(['auth'])->group(function () {
// Dashboard route
//    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
//    Route::post('/dashboard', [DashboardController::class, 'update'])->name('dashboard');

// Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Health Data Routes
    Route::resource('health-data', HealthDataController::class);
    Route::get('/health-data', [HealthDataController::class, 'index'])->name('health-data.index');
    Route::get('/health-data/create', [HealthDataController::class, 'create'])->name('health-data.create');

    // Google Calendar Routes
    Route::get('google/redirect', [GoogleCalendarController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('google/callback', [GoogleCalendarController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('google/add-event', [GoogleCalendarController::class, 'addEvent'])->name('add-event');

    // Settings routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Health Records resource routes
    Route::resource('health-records', HealthRecordController::class);
});

// カレンダー画面のルーティング
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

require __DIR__.'/auth.php';
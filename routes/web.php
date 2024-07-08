<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HealthRecordController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::get('/greeting', function () {
    return 'Hello World';
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard route
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Health Data Routes
    Route::get('/health-data', [HealthDataController::class, 'index'])->name('health-data.index');
    Route::get('/health-data/create', [HealthDataController::class, 'create'])->name('health-data.create');
    Route::post('/health-data', [HealthDataController::class, 'store'])->name('health-data.store');

    // Google Calendar Routes
    Route::get('google/redirect', [GoogleCalendarController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('google/callback', [GoogleCalendarController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('google/add-event', [GoogleCalendarController::class, 'addEvent'])->name('add-event');

    // Settings routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Health Records resource routes
    Route::resource('health-records', HealthRecordController::class);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
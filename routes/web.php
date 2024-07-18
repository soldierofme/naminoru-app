<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\DialogflowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\HealthAnalysisController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/{date}', [CalendarController::class, 'showDay'])->name('calendar.showDay');

    // Family
    Route::resource('family', FamilyMemberController::class);
    Route::get('/family/{familyMember}/share', [FamilyMemberController::class, 'share'])->name('family.share');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chatbot
    Route::get('/chatbot', [DialogflowController::class, 'showChatbot'])->name('chatbot');
    Route::post('/webhook', [DialogflowController::class, 'webhook'])->name('dialogflow.webhook');

    // Input
    Route::get('/input', [InputController::class, 'show'])->name('input.show');

    // Health Data
    Route::resource('health-data', HealthDataController::class);

    // Health Analysis
    Route::get('/health-analysis', [HealthAnalysisController::class, 'index'])->name('health-analysis');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Google Calendar
    Route::prefix('google-calendar')->name('google-calendar.')->group(function () {
        Route::get('connect', [GoogleCalendarController::class, 'connect'])->name('connect');
        Route::get('callback', [GoogleCalendarController::class, 'callback'])->name('callback');
        Route::get('events', [GoogleCalendarController::class, 'getEvents'])->name('events');
        Route::get('add-event', [GoogleCalendarController::class, 'addEvent'])->name('add-event');
    });
});

// API Routes
Route::prefix('api')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/health-data', [HealthDataController::class, 'apiIndex']);
    Route::post('/health-data', [HealthDataController::class, 'apiStore']);
});

require __DIR__.'/auth.php';
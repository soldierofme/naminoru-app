<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\DialogflowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\FamilyMemberController;
use App\Http\Controllers\FamilyHealthAnalysisController; 
use App\Http\Controllers\HealthDashboardController;
use App\Http\Controllers\MoodController; // 追加


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {

    // Input
    Route::get('/input', [InputController::class, 'show'])->name('input.show');

    // Mood
    Route::post('/store-mood', [MoodController::class, 'store'])->name('store.mood');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/{date}', [CalendarController::class, 'showDay'])->name('calendar.showDay');

    // Health-dashboard
    Route::get('/health-dashboard', [HealthDashboardController::class, 'dashboard'])->name('health-dashboard');

    // Family routes
    Route::get('/family/{familyMember}/share', [FamilyMemberController::class, 'share'])->name('family.share');
    Route::get('/family', [FamilyMemberController::class, 'index'])->name('family.index');
    Route::post('/family', [FamilyMemberController::class, 'store'])->name('family.store');
    Route::get('/family/{familyMember}/edit', [FamilyMemberController::class, 'edit'])->name('family.edit');
    Route::put('/family/{familyMember}', [FamilyMemberController::class, 'update'])->name('family.update');
    Route::delete('/family/{familyMember}', [FamilyMemberController::class, 'destroy'])->name('family.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/chatbot', [DialogflowController::class, 'showChatbot'])->name('chatbot');

    // Health Data
    Route::resource('health-data', HealthDataController::class);
    Route::get('/health-data', [HealthDataController::class, 'index'])->name('health-data.index');
    Route::get('/health-data/create', [HealthDataController::class, 'create'])->name('health-data.create');
    Route::post('/health-data', [HealthDataController::class, 'store'])->name('health-data.store');

    // Family-Health-Analysis
    Route::get('/family-health-analysis', [FamilyHealthAnalysisController::class, 'index'])->name('family-health-analysis');

    // Dialogflow webhook
    Route::post('/webhook', [DialogflowController::class, 'webhook'])->name('dialogflow.webhook');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Home
    // Route::get('/home', [HomeController::class, 'index'])->name('home');


    // Google Calendar Routes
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

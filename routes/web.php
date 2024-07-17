<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\DialogflowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\FamilyMemberController;

Route::get('/family/{familyMember}/share', [FamilyMemberController::class, 'share'])->name('family.share');

Route::get('/family', [FamilyMemberController::class, 'index'])->name('family.index');
Route::post('/family', [FamilyMemberController::class, 'store'])->name('family.store');
Route::get('/family/{familyMember}/edit', [FamilyMemberController::class, 'edit'])->name('family.edit');
Route::put('/family/{familyMember}', [FamilyMemberController::class, 'update'])->name('family.update');
Route::delete('/family/{familyMember}', [FamilyMemberController::class, 'destroy'])->name('family.destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/chatbot', [DialogflowController::class, 'showChatbot'])->name('chatbot');

    //
    Route::post('/webhook', [DialogflowController::class, 'webhook'])->name('dialogflow.webhook');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

    //    Route::post('/health-record', [HealthRecordController::class, 'store'])->name('health-record.store');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');

    // Input
    Route::get('/input', [InputController::class, 'show'])->name('input.show');

    // Health Data
    Route::resource('health-data', HealthDataController::class);
    Route::get('/health-data', [HealthDataController::class, 'index'])->name('health-data.index');
    Route::get('/health-data/create', [HealthDataController::class, 'create'])->name('health-data.create');
    Route::post('/health-data', [HealthDataController::class, 'store'])->name('health-data.store');

    // Setting
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    /* Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); */

    // Health Data
    Route::resource('health-data', HealthDataController::class);
    Route::get('/health-data', [HealthDataController::class, 'index'])->name('health-data.index');
    Route::get('/health-data/create', [HealthDataController::class, 'create'])->name('health-data.create');
    Route::post('/health-data', [HealthDataController::class, 'store'])->name('health-data.store');

    // Google Calendar Routes
// Google Calendar Routes
Route::prefix('google-calendar')->name('google-calendar.')->group(function () {
    Route::get('connect', [GoogleCalendarController::class, 'connect'])->name('connect');
    Route::get('callback', [GoogleCalendarController::class, 'callback'])->name('callback');
    Route::get('events', [GoogleCalendarController::class, 'getEvents'])->name('events');
    Route::get('add-event', [GoogleCalendarController::class, 'addEvent'])->name('add-event');
});
    
    /* ImageUpload
     * Route::get('/image', [ImageUploadController::class, 'index'])->name('image.index');
     * Route::get('/image/create', [ImageUploadController::class, 'create'])->name('image.create');
     * Route::post('/image/upload', [ImageUploadController::class, 'store'])->name('image.upload');
     */

});

// API Routes
Route::prefix('api')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/health-data', [HealthDataController::class, 'apiIndex']);
    Route::post('/health-data', [HealthDataController::class, 'apiStore']);
});

require __DIR__.'/auth.php';

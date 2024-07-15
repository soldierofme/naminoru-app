<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\CalendarController;
// use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\DialogflowController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;use App\Http\Controllers\ImageUploadController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::controller(ImageUploadController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/image_upload', 'store')->name('image_upload');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/chatbot', [DialogflowController::class, 'showChatbot'])->name('chatbot');
    Route::post('/webhook', [DialogflowController::class, 'webhook'])->name('dialogflow.webhook');
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
//    Route::post('/health-record', [HealthRecordController::class, 'store'])->name('health-record.store');
    
    Route::get('/calendar', [CalendarController::class, 'index'])->middleware('auth')->name('calendar');
    
    Route::get('/input', [InputController::class, 'show'])->name('input.show');
    
    });

require __DIR__.'/auth.php';
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\HealthDataController;
use App\Http\Controllers\Tweet\TweetIndexController;
use App\Http\Controllers\Tweet\TweetCreateController;
use App\Http\Controllers\Sample\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// auth

Route::middleware('auth')->group(function () {
//    Route::get('/', [InputController::class, 'show'])->name('input.show');
    Route::get('/input', [InputController::class, 'show'])->name('input.show');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/health-data', [HealthDataController::class, 'create'])->name('health-data.create');

});

// test - sample

Route::get('/sample', [\App\Http\Controllers\Sample\IndexController::class,'show']);
Route::get('/sample/{id}', [\App\Http\Controllers\Sample\IndexController::class,'showId']);

// test - tweet
Route::get('/tweet', \App\Http\Controllers\Tweet\TweetIndexController::class)->name('tweet.index');
Route::post('/tweet/create', \App\Http\Controllers\Tweet\TweetCreateController::class)->name('tweet.create');

// auth under here.

require __DIR__.'/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Organiser-only routes
Route::middleware(['auth', 'role:organiser'])->group(function () {
    Route::get('/dashboard', [EventController::class, 'dashboard'])->name('organiser.dashboard'); 
    Route::resource('events', EventController::class)->except(['index', 'show','filter']); 
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->middleware('role:organiser');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store'); 
});


// Attendee-only routes
Route::middleware(['auth', 'role:attendee'])->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/events/{event}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// Public routes for viewing events
Route::get('/events/filter', [EventController::class, 'filter'])->name('events.filter');
Route::get('/', [EventController::class, 'publicIndex'])->name('home'); 
Route::get('/events', [EventController::class, 'publicIndex'])->name('events.list');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');


// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


Route::view('/privacy-policy', 'auth.privacyPolicy')->name('privacy.policy');

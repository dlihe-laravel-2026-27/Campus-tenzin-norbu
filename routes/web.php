<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CLubController;
use App\Http\Controllers\RegistrationController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// '/' => http:://127.0.0.1:8002

    
Route::resource('events',EventController::class);
Route::resource('clubs',ClubController::class);

Route::post('/events/{event}/registration', [RegistrationController::class, 'store'])->name('registrations.store');
Route::delete('/events/{event}/registration', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
Route::get('/events/{event}/myevents', [RegistrationController::class, 'index'])
    ->name('registrations.index');
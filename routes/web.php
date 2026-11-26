<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/registrations/{registration}/edit', [RegistrationController::class, 'edit'])
        ->whereNumber('registration')->name('registrations.edit');
    Route::put('/registrations/{registration}', [RegistrationController::class, 'update'])
        ->whereNumber('registration')->name('registrations.update');
    Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])
        ->whereNumber('registration')->name('registrations.destroy');
});

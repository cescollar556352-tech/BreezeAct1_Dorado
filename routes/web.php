<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// KEEP THIS ONE ONLY
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/booking', function () {
        return view('Booking');
    })->name('booking');

    Route::get('/booking-list', function () {
        return view('Booking-list');
    })->name('booking.list');

    Route::get('/customer', function () {
        return view('CustomerView');
    })->name('customer');

    Route::get('/rooms', function () {
        return view('Rooms');
    })->name('rooms');

    Route::get('/payment', function () {
        return view('payment');
    })->name('payment');
});

require __DIR__.'/auth.php';
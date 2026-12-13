<?php

declare(strict_types=1);

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderCateringController;
use App\Http\Controllers\PressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public website pages
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('About');
})->name('home');

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu.index');

Route::get(
    '/menu/{toastLocation:slug}',
    [MenuController::class, 'location']
)->name('menu.location');

Route::get(
    '/order',
    [OrderCateringController::class, 'index']
)->name('order.index');

Route::get('/gift-card', function () {
    return Inertia::render('GiftCard');
})->name('gift-card');

Route::get('/insiders', function () {
    return Inertia::render('Insiders');
})->name('insiders');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('/careers', function () {
    return Inertia::render('Careers');
})->name('careers');

Route::get('/reservations', function () {
    return Inertia::render('Reservations');
})->name('reservations');

Route::get('/reservation-form', function () {
    return Inertia::render('ReservationForm');
})->name('reservation-form');

Route::get('/press', [PressController::class, 'index'])
    ->name('press');

Route::get('/privacy-policy', function () {
    return Inertia::render('PrivacyPolicy');
})->name('privacy-policy');

Route::get('/faq', function () {
    return Inertia::render('Faq');
})->name('faq');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart');

/*
|--------------------------------------------------------------------------
| Reservation authentication
|--------------------------------------------------------------------------
*/

Route::post(
    '/reservation-auth/send-otp',
    [ReservationAuthController::class, 'sendOtp']
)
    ->middleware('throttle:5,1')
    ->name('reservation-auth.send-otp');

Route::post(
    '/reservation-auth/verify-otp',
    [ReservationAuthController::class, 'verifyOtp']
)
    ->middleware('throttle:10,1')
    ->name('reservation-auth.verify-otp');

Route::get(
    '/reservation-auth/status',
    [ReservationAuthController::class, 'status']
)->name('reservation-auth.status');

Route::post(
    '/reservation-auth/sign-out',
    [ReservationAuthController::class, 'signOut']
)->name('reservation-auth.sign-out');

/*
|--------------------------------------------------------------------------
| Protected authenticated pages
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Authentication routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
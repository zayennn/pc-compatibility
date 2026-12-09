<?php
// routes/web.php  — to be created in your Laravel project.
// NOTE: These routes are provided for completeness. No controllers,
// no models, no data — every route returns a static Blade view.

use Illuminate\Support\Facades\Route;

// Public
Route::view('/', 'pages.home')->name('home');
Route::view('/games', 'pages.games.index')->name('games.index');
Route::get('/games/{slug}', function (string $slug) {
    return view('pages.games.show', ['slug' => $slug]);
})->name('games.show');
Route::view('/checker', 'pages.checker.index')->name('checker.index');
Route::view('/compare', 'pages.compare.index')->name('compare.index');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');

// Auth (visual prototypes only — GET routes only)
Route::view('/login', 'pages.auth.login')->name('login');
Route::view('/register', 'pages.auth.register')->name('register');
Route::view('/forgot-password', 'pages.auth.forgot-password')->name('password.request');
Route::view('/reset-password', 'pages.auth.reset-password')->name('password.reset');
Route::view('/verify-email', 'pages.auth.verify-email')->name('verification.notice');

// Public informational pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/maintenance', 'errors.maintenance')->name('maintenance');
Route::view('/coming-soon', 'errors.coming-soon')->name('coming-soon');

// errors
Route::view('/preview-404', 'errors.404')->name('preview.404');
Route::view('/preview-500', 'errors.500')->name('preview.500');

// Dashboard (visual prototypes only)
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::view('/', 'pages.dashboard.index')->name('index');
    Route::view('/my-pc', 'pages.dashboard.my-pc')->name('my-pc');
    Route::view('/saved-games', 'pages.dashboard.saved-games')->name('saved-games');
    Route::view('/history', 'pages.dashboard.history')->name('history');
    Route::view('/profile', 'pages.dashboard.profile')->name('profile');
    Route::view('/settings', 'pages.dashboard.settings')->name('settings');
});
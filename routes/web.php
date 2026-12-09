<?php

use Illuminate\Support\Facades\Route;

// =====================================================
// PUBLIC PAGES
// =====================================================

Route::view('/', 'pages.home')->name('home');

Route::view('/games', 'pages.games.index')
    ->name('games.index');

Route::get('/games/{slug}', function (string $slug) {
    return view('pages.games.show', ['slug' => $slug]);
})->name('games.show');

Route::view('/checker', 'pages.checker.index')
    ->name('checker.index');

Route::view('/compare', 'pages.compare.index')
    ->name('compare.index');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');

Route::view('/maintenance', 'errors.maintenance')
    ->name('maintenance');

Route::view('/coming-soon', 'errors.coming-soon')
    ->name('coming-soon');

Route::view('/preview-404', 'errors.404')
    ->name('preview.404');

Route::view('/preview-500', 'errors.500')
    ->name('preview.500');


// =====================================================
// AUTH PAGES
// =====================================================

Route::view('/login', 'pages.auth.login')
    ->name('login');

Route::view('/register', 'pages.auth.register')
    ->name('register');

Route::view('/forgot-password', 'pages.auth.forgot-password')
    ->name('password.request');

Route::view('/reset-password', 'pages.auth.reset-password')
    ->name('password.reset');

Route::view('/verify-email', 'pages.auth.verify-email')
    ->name('verification.notice');


// =====================================================
// USER DASHBOARD
// Login required + user/admin role
// =====================================================

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', 'role:user,admin'])
    ->group(function () {

        Route::view('/', 'pages.dashboard.index')
            ->name('index');

        Route::view('/my-pc', 'pages.dashboard.my-pc')
            ->name('my-pc');

        Route::view('/saved-games', 'pages.dashboard.saved-games')
            ->name('saved-games');

        Route::view('/history', 'pages.dashboard.history')
            ->name('history');

        Route::view('/profile', 'pages.dashboard.profile')
            ->name('profile');

        Route::view('/settings', 'pages.dashboard.settings')
            ->name('settings');
    });


// =====================================================
// ADMIN AREA
// Login required + admin role only
// =====================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', function () {
            return 'Admin area - authentication successful.';
        })->name('index');
    });
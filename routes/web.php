<?php

use App\Http\Controllers\AuthController;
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

Route::redirect('/can-i-run-it', '/checker')
    ->name('checker.legacy');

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
// GUEST ROUTES
// Only accessible when NOT logged in
// =====================================================

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
    // Password reset placeholders
    Route::view('/forgot-password', 'pages.auth.forgot-password')
        ->name('password.request');
    Route::view('/reset-password', 'pages.auth.reset-password')
        ->name('password.reset');
});


// =====================================================
// AUTHENTICATED ROUTES
// =====================================================

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// =====================================================
// USER DASHBOARD
// User and Admin can access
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
// Admin only
// =====================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::view('/', 'pages.admin.index')->name('index');
        Route::view('/users', 'pages.admin.users')->name('users');
        Route::view('/games', 'pages.admin.games')->name('games');
        Route::view('/hardware', 'pages.admin.hardware')->name('hardware');
        Route::view('/reports', 'pages.admin.reports')->name('reports');
        Route::view('/system', 'pages.admin.system')->name('system');
    });
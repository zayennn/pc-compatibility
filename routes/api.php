<?php

use App\Http\Controllers\Api\HardwareController;
use Illuminate\Support\Facades\Route;

Route::prefix('hardware')->name('api.hardware.')->group(function () {
    Route::get('/search', [HardwareController::class, 'search'])
        ->name('search');

    Route::get('/cpus', [HardwareController::class, 'cpus'])
        ->name('cpus.index');

    Route::get('/gpus', [HardwareController::class, 'gpus'])
        ->name('gpus.index');

    Route::get('/cpus/{slug}', [HardwareController::class, 'showCpu'])
        ->name('cpus.show');

    Route::get('/gpus/{slug}', [HardwareController::class, 'showGpu'])
        ->name('gpus.show');

    Route::get('/filters', [HardwareController::class, 'filters'])
        ->name('filters');
});
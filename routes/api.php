<?php

use Illuminate\Support\Facades\Route;

Route::prefix('')->middleware(['tenant'])
    ->name('api.')->group(function () {
        Route::prefix('events')->name('events.')->group(base_path('routes/api/events.php'));
    });

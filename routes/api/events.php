<?php

use App\Http\Controllers\v1\Events\EventController;
use Illuminate\Support\Facades\Route;


Route::prefix('')->group(function () {
    Route::get('', [EventController::class, 'index'])->name('index');
    Route::post('', [EventController::class, 'create'])->name('create');
});

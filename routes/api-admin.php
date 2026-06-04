<?php

use App\Http\Controllers\Api\CharacterController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // ADMIN ONLY
    Route::middleware('admin')->prefix('characters')->name('admin.characters.')->group(function () {
        Route::post('/pagination', [CharacterController::class, 'index'])->name('index');
        Route::post('/store', [CharacterController::class, 'store'])->name('store');
        Route::put('/show/{id}', [CharacterController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CharacterController::class, 'destroy'])->name('destroy');
    });
});

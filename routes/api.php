<?php

use App\Http\Controllers\Api\CharacterController;
use Illuminate\Support\Facades\Route;

Route::get('/characters', [CharacterController::class, 'index'])->name('public.characters.index');
Route::get('/characters/{id?}', [CharacterController::class, 'details'])->name('public.characters.details');

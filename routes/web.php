<?php

use Illuminate\Support\Facades\Route;

Route::any('{any}', function() {
    return response()->json([
        'message' => 'Web routes are disabled. Use API endpoints only.'
    ], 403);
})->where('any', '.*');

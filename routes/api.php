<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('public')->group(function () {
    //
});

Route::prefix('admin')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/me', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Authenticated successfully.',
                'data' => $request->user(),
            ]);
        });
    });
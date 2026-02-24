<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SocialAuthController;

Route::prefix('auth')->group(function () {

    Route::post('/social-login', [SocialAuthController::class, 'socialLogin']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', function (\Illuminate\Http\Request $request) {
            return response()->json($request->user());
        });

        Route::post('/logout', function (\Illuminate\Http\Request $request) {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logged out']);
        });
    });
});
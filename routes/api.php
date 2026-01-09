<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});

Route::apiResource('hobbies', App\Http\Controllers\HobbyController::class)->except('show', 'create', 'edit');

<?php

use App\Http\Controllers\ExternalApiController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('external-tasks')->group(function () {
    Route::get('/', [ExternalApiController::class, 'index']);
    Route::get('/{id}', [ExternalApiController::class, 'show']);
    Route::post('/', [ExternalApiController::class, 'store']);
});

Route::apiResource('tasks', TaskController::class);
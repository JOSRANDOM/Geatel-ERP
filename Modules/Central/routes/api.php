<?php

use Illuminate\Support\Facades\Route;
use Modules\Central\Http\Controllers\CentralController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('centrals', CentralController::class)->names('central');
});

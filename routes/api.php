<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdnController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok'
    ]);
});

Route::post('/mutation', [AdnController::class, 'hasMutation']);

Route::get('/stats', [AdnController::class, 'stats']);

Route::get('/list', [AdnController::class, 'list']);

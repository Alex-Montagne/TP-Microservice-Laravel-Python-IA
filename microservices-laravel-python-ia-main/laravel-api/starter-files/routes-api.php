<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API fonctionne !',
        'timestamp' => now()
    ]);
});

// Route pour récupérer les utilisateurs (GET /api/users)
Route::get('/users', [UserController::class, 'index']);

// Route pour faire une prédiction (POST /api/predict)
Route::post('/predict', [UserController::class, 'predict']);
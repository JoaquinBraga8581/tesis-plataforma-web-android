<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\ProductoController;
use App\Http\Controllers\api\CourseController;
use App\Http\Controllers\api\OutfitController;
use App\Http\Controllers\MercadoPagoController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/google-login', [AuthController::class, 'googleLogin']);

// Rutas públicas para home
Route::get('/outfit-today', [OutfitController::class, 'getTodayOutfit']);
Route::get('/outfit-color/{color}', [OutfitController::class, 'getOutfitByColor']);
Route::get('/products', [ProductoController::class, 'index']);

// Rutas de MercadoPago (públicas para webhooks)
Route::post('/mercadopago/notification', [MercadoPagoController::class, 'notification'])
    ->name('mercado_pago.notification');
Route::post('/mercadopago/preference-test', [MercadoPagoController::class, 'createPaymentPreference'])->middleware(\App\Http\Middleware\DebugAuthMiddleware::class);// Rutas protegidas (requieren autenticación)

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'updateProfile']);

    // Productos (compra)
    Route::get('/products', [ProductoController::class, 'index']);
    Route::post('/products/{id}/purchase', [ProductoController::class, 'purchase']);

    // Cursos
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    Route::get('/courses/{id}/videos', [CourseController::class, 'getVideos']);
    Route::get('/courses/{id}/pdfs', [CourseController::class, 'getPdfs']);

    // MercadoPago (crear preferencia)
    Route::post('/mercadopago/preference', [MercadoPagoController::class, 'createPaymentPreference'])
        ->middleware(\App\Http\Middleware\SimpleAuthMiddleware::class);
}); 

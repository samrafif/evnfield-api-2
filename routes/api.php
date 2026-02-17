<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\RegistrationController;
use App\Http\Controllers\API\CheckInController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::get('/events/{event}', [EventController::class, 'show']);
    Route::put('/events/{event}', [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);
    
    Route::post('/events/{event}/register', [RegistrationController::class, 'register']);
    Route::get('/events/{event}/attendees', [RegistrationController::class, 'attendees']);
    Route::get('/events/{event}/qr-code', [RegistrationController::class, 'getQRCode']);
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations']);
    
    Route::post('/check-in', [CheckInController::class, 'checkIn']);
    Route::post('/check-out', [CheckInController::class, 'checkOut']);
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\ServiceRequestController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskAssignmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;



Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);


Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Welcome, your email is verified!']);
    });
});

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return response()->json(['message' => 'Email verified successfully!']);
})->middleware(['auth:sanctum', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return response()->json(['message' => 'Verification link sent!']);
})->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');






Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

# social
Route::get('auth/{provider}/redirect', [SocialAuthController::class, 'redirectToProvider']); // optional
Route::get('auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);
// in routes/api.php
Route::post('auth/google', [SocialAuthController::class, 'googleMobile']);

# For mobile: add POST token route that accepts provider & id_token and then verifies & issues token.

# Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('service-requests', ServiceRequestController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('task-assignments', TaskAssignmentController::class);
    Route::post('service-requests/{id}/assign', [ServiceRequestController::class, 'assign']); // sample custom
    Route::apiResource('reviews', ReviewController::class);
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead']);
});

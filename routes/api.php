<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\FeedbackController;
use App\Http\Controllers\Backend\SettingsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::post('/feedback/submit', [FeedbackController::class, 'submit']);

//-------------------------- Admin Routes ------------------------------
Route::middleware(['auth:api','role:admin'])->group(function () {
    Route::get('/dashboard',[DashboardController::class,'dashboard']);
    Route::post('/storeAgent', [UserController::class, 'storeAgent']);
    Route::get('/agents',[UserController::class,'agents']);
    Route::get('/feedbackList', [FeedbackController::class,'feedbackList']);
    Route::post('/storeSettings', [SettingsController::class, 'storeSettings']);
});

//-------------------------- Agent Routes ------------------------------
Route::middleware(['auth:api','role:agent'])->group(function(){
    Route::get('/agent/dashboard', [DashboardController::class,'agentDashboard']);
    Route::get('/agent/feedback', [FeedbackController::class,'agentFeedback']);
    
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Frontend\FeedbackController;
use App\Http\Controllers\Frontend\SettingsController;
use App\Http\Controllers\Frontend\DomainVerificationController;
use Illuminate\Http\Request;

Route::get('/',[AuthController::class,'showLogin'])->middleware('guest')->name('login');;
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//--------------------------- Admin Routes ---------------------------
Route::middleware(['auth', 'preventBackHistory', 'role:admin'])->group(function(){
    Route::get('/dashboard',[DashboardController::class,'dashboard']);

    Route::get('/agents',[UserController::class,'agents']);
    Route::post('/storeAgent',[UserController::class,'storeAgent']);

    Route::get('/feedbackList', [FeedbackController::class,'feedbackList']);

    Route::get('/settings' , [SettingsController::class, 'settings']);
    Route::post('/storeSettings' , [SettingsController::class, 'storeSettings']);

    Route::post('/notifications/mark-as-read/{id}', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['status' => 'success']);
    })->middleware('auth');


    Route::get('/verify-domain', [DomainVerificationController::class, 'index'])->name('verify.index');
    Route::post('/verify-domain/start', [DomainVerificationController::class, 'startVerification'])->name('verify.start');
    Route::post('/verify-domain/check', [DomainVerificationController::class, 'checkVerification'])->name('verify.check');

});

    Route::get('/feedback/{token}',[FeedbackController::class,'showForm']);
    Route::post('/submitFeedback', [FeedbackController::class,'submitFeedback']);

    Route::post('/feedback/submit', [FeedbackController::class, 'submit']);

Route::get('/embedform', function () {
    return view('embedform');
});

//-------------------------- Agent Routes ------------------------------
Route::middleware(['auth', 'preventBackHistory', 'role:agent'])->group(function(){
    Route::get('/agent/dashboard', [DashboardController::class,'agentDashboard']);

    Route::get('/agent/feedback', [FeedbackController::class,'agentFeedback']);
});
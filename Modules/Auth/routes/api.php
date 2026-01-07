<?php

use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Modules\Auth\app\Http\Controllers\ForgotPasswordController;
use Modules\Auth\app\Http\Controllers\LoginController;
use Modules\Auth\app\Http\Controllers\RegisterController;
use Modules\Auth\app\Http\Controllers\SMSVerificationController;
use Modules\Auth\app\Http\Controllers\UserController;
use Modules\Auth\app\Http\Controllers\VerificationController;


Route::group(['middleware' => ['api']], function () {
    Route::post('/reset-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
    Route::post('/sms/verify', [SMSVerificationController::class, 'verify']);
    Route::post('/sms/verify-and-register', [RegisterController::class, 'verifyAndRegister']);
});
Route::group(['middleware' => ['api', 'is_sms_verified']], function () {
    Route::post('/oauth/token', [AccessTokenController::class, 'issueToken'])->middleware(['oauth']);
    Route::post('/login', [LoginController::class, 'login']);
});

Route::group(['prefix' => 'user', 'middleware' => ['auth:api', 'api', 'is_sms_verified','is_blocked']], function () {
    Route::put('/locale', [UserController::class, 'changeLocale']);
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout.api');
    Route::get('/', [LoginController::class, 'getUserByToken']);
    Route::get('/resend-verification', [VerificationController::class, 'resend'])->name('resend.api');
});


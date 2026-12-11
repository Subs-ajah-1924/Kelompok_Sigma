<?php

use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('verify-otp', [OtpController::class, 'showVerify'])->name('otp.show');
    Route::post('verify-otp', [OtpController::class, 'verify'])
        ->middleware('throttle:6,1')
        ->name('otp.verify');
    Route::post('resend-otp', [OtpController::class, 'resend'])
        ->middleware('throttle:3,10')
        ->name('otp.resend');
});

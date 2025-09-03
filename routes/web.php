<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;

use Illuminate\Support\Facades\Redirect;

Route::get('/', function () {
    return Redirect::to('/otp');
});


// OTP ROUTES
Route::get('/otp', [OtpController::class, 'index']);
Route::post('/otp/send', [OtpController::class, 'send'])->name('otp.send');
Route::get('/otp/verify', [OtpController::class, 'verifyForm'])->name('otp.verify.form');
Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify');

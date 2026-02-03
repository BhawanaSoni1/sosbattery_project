<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController as AuthV1;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// V1
Route::prefix('v1')->group(function (){
    Route::post('/check-mobile', [AuthV1::class, 'checkMobile']);
    Route::post('/login/send-otp', [AuthV1::class, 'sendLoginOtp']);
    Route::post('/login/verify-otp', [AuthV1::class, 'verifyLoginOtp']);
    Route::post('/login', [AuthV1::class, 'login']);
});

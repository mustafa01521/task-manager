<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// ↓ هذا السطر هو الأهم - تأكد من وجوده ↓
use App\Http\Controllers\WelcomeController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// ↓ الطريقة الصحيحة ↓
Route::get('welcome', [WelcomeController::class, 'welcome']);
Route::get('user/{id}', [UserController::class, 'CheckUser']);

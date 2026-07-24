<?php

use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/staff', [StaffController::class,'index']);
Route::get('/Title', [StaffController::class,'index']);
Route::get('/Organization', [StaffController::class,'index']);

Route::resource('staff', StaffController::class);
Route::resource('Title', StaffController::class);
Route::resource('Organization', StaffController::class);
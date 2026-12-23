<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::group(['middleware' => ['auth']], function (){
    Route::post('/logout', [AuthController::class, 'store'])->name('login.store');
    Route::get('/dashboard', [App\Http\Controllers\DashController::class, 'create'])->name('dashboard');
});
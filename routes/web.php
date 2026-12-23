<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::group(['middleware' => ['auth']], function (){
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\DashController::class, 'create'])->name('dashboard');

    Route::get('/register', [EmployeeController::class, 'create'])->name('register');
    Route::post('/register', [EmployeeController::class, 'store'])->name('register.store');

    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('employees.index');
});
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::group(['middleware' => ['auth']], function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/register', [EmployeeController::class, 'create'])->name('register');
    Route::post('/register', [EmployeeController::class, 'store'])->name('register.store');

    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');

    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
});

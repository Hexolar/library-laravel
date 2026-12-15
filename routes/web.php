<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoanController;

Route::get('/', [EmployeeController::class, 'index']);
Route::post('/employees/{employee}/login', [EmployeeController::class, 'login']);
Route::post('/employees/{employee}/status', [EmployeeController::class, 'setStatus']);
Route::post('/logout', [EmployeeController::class, 'logout']);
Route::get('/loans', [LoanController::class, 'index']);
Route::get('/loans/create', [LoanController::class, 'create']);
Route::post('/loans', [LoanController::class, 'store']);
Route::get('/loans/{loan}/edit', [LoanController::class, 'edit']);
Route::put('/loans/{loan}', [LoanController::class, 'update']);
Route::delete('/loans/{loan}', [LoanController::class, 'destroy']);
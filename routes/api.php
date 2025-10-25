<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeesController;

Route::get('/allEmployees', [EmployeesController::class, 'getAllEmployees']);
Route::get('/searchEmployees', [EmployeesController::class, 'searchEmployees']);
Route::delete('/deleteEmployee', [EmployeesController::class, 'destroy']);

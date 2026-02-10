<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('companies', CompanyController::class);


Route::resource('employees', EmployeeController::class);


Route::resource('attendances', AttendanceController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);

Route::resource('leaves', LeaveController::class)
    ->parameters(['leaves' => 'leave']);


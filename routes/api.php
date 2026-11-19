<?php

use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;

// Student API routes
Route::apiResource('students', StudentController::class);

// Course API routes
Route::apiResource('courses', CourseController::class);

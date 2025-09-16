<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ScheduleController;

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::middleware('role:admin')->post('/register', [AuthController::class, 'register']);
});


Route::middleware('auth:api')->get('/students', [StudentController::class, 'index']);
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('/active-students', [StudentController::class, 'activeStudents']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{id}', [StudentController::class, 'getById']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);
});

Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::get('/active-teachers', [TeacherController::class, 'activeTeachers']);
    Route::post('/teachers', [TeacherController::class, 'store']);
    Route::get('/teachers/{id}', [TeacherController::class, 'getById']);
    Route::put('/teachers/{id}', [TeacherController::class, 'update']);
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy']);
});

Route::middleware('auth:api')->get('/schedules', [ScheduleController::class, 'index']);
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('/schedules-history', [ScheduleController::class, 'history']);
    Route::post('/schedules', [ScheduleController::class, 'store']);
    Route::get('/schedules/{id}', [ScheduleController::class, 'getById']);
    Route::put('/schedules/{id}', [ScheduleController::class, 'update']);
    Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy']);
});

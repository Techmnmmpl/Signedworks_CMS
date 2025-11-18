<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\LoginController;
use App\Http\Controllers\backend\RegisterController;
use App\Http\Controllers\backend\HomeController;
use App\Http\Controllers\backend\UsersController;
use App\Http\Controllers\backend\ProjectsController;
use App\Http\Controllers\backend\LabReportController;
use App\Http\Controllers\backend\ObjectiveController;


Route::get('/', [LoginController::class, 'index']);
Route::get('/register', [RegisterController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/users', [UsersController::class, 'index']);
Route::get('/projects', [ProjectsController::class, 'index']);
Route::get('/lab-reports', [LabReportController::class, 'index']);
Route::get('/objective', [ObjectiveController::class, 'index']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student-list', [StudentController::class, 'index']);
Route::get('/add-student', [StudentController::class, 'addStudent']);
Route::post('/save-student', [StudentController::class, 'saveStudent']);
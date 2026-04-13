<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () { return view('welcome'); });

Route::get('/create',           [StudentController::class, 'create']);
Route::post('/students',        [StudentController::class, 'store']);
Route::get('/students',         [StudentController::class, 'index']);
Route::get('/update/{id}',      [StudentController::class, 'edit']);
Route::put('/students/{id}',    [StudentController::class, 'update']);
Route::get('/delete/{id}',      [StudentController::class, 'delete']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
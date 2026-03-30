<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GpaController;

Route::get('/gpa', [GpaController::class, 'index']);
Route::post('/gpa', [GpaController::class, 'store']);

Route::get('/edit/{id}', [GpaController::class, 'edit']);
Route::post('/update/{id}', [GpaController::class, 'update']);
Route::get('/delete/{id}', [GpaController::class, 'delete']);
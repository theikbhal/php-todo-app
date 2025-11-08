<?php

use App\Http\Controllers\TodoController;

// Show the TODO list on homepage
Route::get('/', [TodoController::class, 'index']);

// CRUD routes for TODO
Route::post('/todo', [TodoController::class, 'store']);
Route::put('/todo/{id}', [TodoController::class, 'update']);
Route::delete('/todo/{id}', [TodoController::class, 'destroy']);
Route::post('/todo/reorder', [TodoController::class, 'reorder']);

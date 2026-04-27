<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']); 
Route::post('/login',    [AuthController::class, 'login']);    

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']); 

    // apiResource crée automatiquement les 5 routes REST d'un coup :
    // GET    /tasks          → TaskController@index
    // POST   /tasks          → TaskController@store
    // GET    /tasks/{task}   → TaskController@show
    // PUT    /tasks/{task}   → TaskController@update
    // DELETE /tasks/{task}   → TaskController@destroy
    Route::apiResource('tasks', TaskController::class);
});
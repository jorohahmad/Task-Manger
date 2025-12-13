<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('registerStudent',[StudentController::class,'register']);
Route::post('loginStudent',[StudentController::class,'login']);
Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::post('logout',[UserController::class,'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){
Route::get('task/{id}/user',[TaskController::class,'getTaskUser']);
Route::get('task/{id}/ctegories',[TaskController::class,'getTaskCtegories']);
Route::post('tasks/{taskid}/ctegories',[TaskController::class,'addCategoriesToTask']);
Route::apiResource('tasks',TaskController::class);
Route::get('task',[TaskController::class,'getforadmin'])->middleware('isAdmin');

Route::post('profile',[ProfileController::class,'store']);
Route::put('profile',[ProfileController::class,'update']);

Route::get('user',[UserController::class,'getUser']);
Route::get('users',[UserController::class,'getUsers']);
Route::get('user/profile',[UserController::class,'getProfile']);
Route::get('user/tasks',[UserController::class,'getUserTasks']);

Route::post('ctegories/{categoryid}/tasks',[CategoryController::class,'addtasksToCategory']);
Route::get('ctegory/{id}/tasks',[CategoryController::class,'getCtegoryTask']);

});



//apiresources or
// Route::post('tasks',[TaskController::class,'store']);
// Route::get('tasks',[TaskController::class,'index']);
// Route::get('tasks/{id}',[TaskController::class,'show']);
// Route::put('tasks/{id}',[TaskController::class,'update']);
// Route::delete('tasks/{id}',[TaskController::class,'destroy']);
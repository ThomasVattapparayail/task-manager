<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/',[TaskController::class,'index'])->name('welcome');
Route::post('/task-store',[TaskController::class,'store'])->name('task-store');
Route::post('/position',[TaskController::class,'reOrder'])->name('task-reorder');
Route::put('/task-update',[TaskController::class,'update'])->name('task-update');
Route::post('task-delete',[TaskController::class,'destroy'])->name('task-delete');
Route::post('/project-store',[ProjectController::class,'store'])->name('project-store');
Route::get('/task-list/{id}',[TaskController::class,'taskList'])->name('taskList');
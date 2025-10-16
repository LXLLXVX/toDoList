<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ToDoListController;

Route::resource('toDoList', ToDoListController::class);


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;

Route::get('/', function () {
    return view('welcome');
});


Route::name('students.')->prefix('students')->group(function () {
    Route::get('/',[StudentsController::class,'index'])->name('index');

    Route::get('/{id}', [StudentsController::class,'show'])->name('show');
});
 
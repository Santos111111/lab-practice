<?php

use Illuminate\Support\Facades\Route;
use App\Models\Student;

Route::get('/', function () {
    return view('welcome');
});

/* Get all students */
Route::get('/students', function () {
    return Student::all();
});

/* Get first student */
Route::get('/student-first', function () {
    return Student::first();
});

/* Find student by ID */
Route::get('/student/{id}', function ($id) {
    return Student::find($id);
});

<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home');
});

Route::resource('students', StudentController::class);

Route::get('/about', function(){
    return view('about');
});

<?php

use Illuminate\Support\Facades\Route;


Route::redirect('/', 'litsey');
Route::resource('litsey', \App\Http\Controllers\studentsContoller::class);

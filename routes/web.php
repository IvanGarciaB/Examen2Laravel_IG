<?php

use App\Http\Controllers\BlogControllerIG;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [BlogControllerIG::class, 'index']);

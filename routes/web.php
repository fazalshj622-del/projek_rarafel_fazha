<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //return view('welcome');
    return "Sistem Informasi - Route";
});
route::get('/well', function () {return view('welcome');});
Route::get('/post', [Postcontroller::class, 'index']);
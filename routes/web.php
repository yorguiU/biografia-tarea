<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/name', function () {
    return view('mi_name'); 
});

Route::get('/procedencia', function () {
    return view('procedencia');
});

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

Route::get('/niñez', function () {
    return view('miniñes');
});

Route::get('/adolescencia', function () {
    return view('miadolesencia');
});

Route::get('/presente', function () {
    return view('mi_presente');
});

Route::get('/metas', function () {
    return view('mis_metas');
});

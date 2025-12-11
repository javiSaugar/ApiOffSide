<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('prueba');
});

Route::get('/documentacion-offside', function () {
    return view('docum'); 
});

Route::get('/recuperador', function () {
    return view('recuContras'); 
})->name('password.reset');
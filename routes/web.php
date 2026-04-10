<?php

use Illuminate\Support\Facades\Route;

// Ruta principal
Route::get('/', function () {
    return view('home');
});

// Ruta de fotos
Route::get('/photos', function () {
    return view('photos');
});

// Ruta de contacto
Route::get('/contact', function () {
    return view('contact');
});

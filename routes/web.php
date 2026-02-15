<?php

use Illuminate\Support\Facades\Route;

// Ruta principal (Home)
Route::get('/', function () {
    return redirect('/perfil');
});

// Ruta para el Perfil
Route::get('/perfil', function () {
    return view('perfil');
});

// Ruta para Intereses
Route::get('/perfil/intereses', function () {
    return view('intereses');
});

// Ruta para Habilidades
Route::get('/perfil/habilidades', function () {
    return view('habilidades');
});

// Ruta para Metas
Route::get('/perfil/metas', function () {
    return view('metas');
});
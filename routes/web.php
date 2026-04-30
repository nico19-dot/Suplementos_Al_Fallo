<?php

use App\Http\Controllers\ControladorS_A_F;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
});

Route::get('/sobre-nosotros', function () {
return view('sobre-nosotros');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/registro', function () {
    return view('registro');
});

Route::get('/Comercializacion', function () {
    return view('Comercializacion');
});

Route::get('/terminos-y-condiciones', function () {
    return view('terminos-y-condiciones');
});

Route::get('/productos-insane', function () {
    return view('Productos-insane');
});

Route::get('/contacto', function () {
    return view('contacto');
});

Route::post('/contacto', [ControladorS_A_F::class, 'procesar']); 

Route::get('/creatinas', function () {
    return view('Creatinas');
});

Route::get('/proteinas', function () {
    return view('Proteinas');
});

Route::get('/pre-entrenos', function () {
    return view('Pre-entrenos');
});

Route::get('/Productos-insane', function () {
    return view('Productos-insane');
});
Route::get('/Productos-star', function () {
    return view('Productos-star');
});
Route::get('/Productos-gold', function () {
    return view('Productos-gold');
});

Route::get('/Pagina_en_construccion', function () {
    return view('Pagina-en-construccion');
});
Route::get('/productos-insane', function () {
    return view('Productos-insane');
});
Route::get('/productos-star', function () {
    return view('Productos-star');
});

Route::get('/productos-gold', function () {
    return view('Productos-gold');
});

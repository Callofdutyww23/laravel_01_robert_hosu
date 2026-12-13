<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'homepage')->name('home');
Route::view('/pagina-1', 'pagina-1')->name('pagina1');
Route::view('/pagina-2', 'pagina-2')->name('pagina2');

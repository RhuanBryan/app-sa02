<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('inicio');
})->name('inicio');

Route::get('/teste', [\App\Http\Controllers\TesteController::class, 'index']) -> name('teste');

Auth::routes();

Route::get('/disciplinas', [App\Http\Controllers\DisciplinaController::class, 'index'])->name('disciplinas');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
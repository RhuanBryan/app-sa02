<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('inicio');
})->name('inicio');

Route::get('/teste', [\App\Http\Controllers\TesteController::class, 'index']) -> name('teste');

Auth::routes();

Route::get('/disciplinas', [App\Http\Controllers\DisciplinaController::class, 'index'])->name('disciplinas');

Route::get('/editar', [App\Http\Controllers\DisciplinaController::class, 'edit'])->name('editar');

Route::put('/atualizar', [App\Http\Controllers\DisciplinaController::class, 'update'])->name('atualizar');

Route::put('/incluir', [App\Http\Controllers\DisciplinaController::class, 'store'])->name('incluir.disciplina');

Route::get('disciplina/{id}/delete', [App\Http\Controllers\DisciplinaController::class, 'destroy'])->name('disciplina.delete');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
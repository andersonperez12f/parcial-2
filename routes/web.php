<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EstudianteController;

Route::resource('estudiantes', EstudianteController::class);

Route::get('/', [EstudianteController::class, 'create'])->name('estudiantes.create');

Route::get('/home', [HomeController::class, 'index']);
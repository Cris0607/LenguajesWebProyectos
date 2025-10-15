<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectosController;

Route::get('/', fn() => view('welcome'));

// CRUD principal
Route::resource('projects', ProyectosController::class);

// Vista para eliminar con confirmación
Route::get('projects/{id}/delete', [ProyectosController::class, 'showDelete'])->name('projects.showDelete');

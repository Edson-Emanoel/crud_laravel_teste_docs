<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Rota Principal (Lista e Form)
Route::get('/', [TaskController::class, 'index'])->name('home');

// Rota para Salvar
Route::post('/task', [TaskController::class, 'store'])->name('task.store');

// Rota para Deletar
Route::delete('/task/{id}', [TaskController::class, 'destroy'])->name('task.destroy');

// Rota para Marcar como Feito
Route::patch('/task/{id}/toggle', [TaskController::class, 'toggle'])->name('task.toggle');
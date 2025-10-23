<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::get('/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('/store', [TodoController::class, 'store'])->name('todos.store');
Route::delete('/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
Route::patch('/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');

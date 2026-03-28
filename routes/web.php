<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\ColumnController;
use App\Http\Controllers\CardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BoardController::class, 'index'])->name('home');

Route::resource('boards', BoardController::class)->except(['index']);

Route::post('/boards/{board}/columns', [ColumnController::class, 'store'])->name('columns.store');
Route::get('/columns/{column}/edit', [ColumnController::class, 'edit'])->name('columns.edit');
Route::put('/columns/{column}', [ColumnController::class, 'update'])->name('columns.update');
Route::delete('/columns/{column}', [ColumnController::class, 'destroy'])->name('columns.destroy');

Route::post('/columns/{column}/cards', [CardController::class, 'store'])->name('cards.store');
Route::get('/cards/{card}/edit', [CardController::class, 'edit'])->name('cards.edit');
Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
Route::patch('/cards/reorder', [CardController::class, 'reorder'])->name('cards.reorder');
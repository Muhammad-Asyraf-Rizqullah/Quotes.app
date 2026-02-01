<?php

use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

// Grouping rute agar rapi
Route::get('/', [QuoteController::class, 'index'])->name('quotes.index');
Route::get('/create', [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/store', [QuoteController::class, 'store'])->name('quotes.store');
Route::get('/quotes/{id}/edit', [QuoteController::class, 'edit'])->name('quotes.edit');
Route::put('/quotes/{id}', [QuoteController::class, 'update'])->name('quotes.update');
Route::delete('/quotes/{id}', [QuoteController::class, 'destroy'])->name('quotes.destroy');
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;



Route::get('/', function () {
    return redirect()->route('books.index');

});

Route::resource('books', App\Http\Controllers\BookController::class);
Route::get('books/search', [BookController::class, 'search'])->name('books.search');


<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
//    Route::controller(BookController::class)->group(function () {
//        Route::get('/books', 'index')->name('books');
//        Route::get('/books/create', 'create')->name('books.create');
//        Route::post('/books', 'store')->name('books.store');
//        Route::get('/books/{book}', 'show')->name('books.show');
//        Route::get('/books/{book}/edit', 'edit')->name('books.edit');
//        Route::put('/books/{book}', 'update')->name('books.update');
//        Route::delete('/books/{book}', 'destroy')->name('books.destroy');
//    });
    Route::resource('books', BookController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

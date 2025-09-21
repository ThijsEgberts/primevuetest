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
    //Book routes:
    Route::get('/books/export', [BookController::class, 'exportBooks'])->name('books.export');
    Route::resource('books', BookController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MailListController;
use App\Http\Controllers\WebPageController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\MenuItemController;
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

    //mailman routes
    Route::delete('/mail-lists/{listId}/{memberId}', [MailListController::class, 'removeMember'])->name('mail-list.remove-member');
    Route::resource('mail-lists', MailListController::class);

    //webpage admin routes
    Route::get('/web-pages/export', [WebPageController::class, 'exportWebPages'])->name('web-pages.export');
    Route::resource('web-pages', WebPageController::class);

    //menu items/ menubar routes
    Route::get('/menu-items', [MenuItemController::class, 'index'])->name('menu-items.index');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/{slug}', [FrontEndController::class, 'showPage'])->name('showPage');

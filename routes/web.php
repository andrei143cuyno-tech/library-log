<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

// Home page
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Book management
Route::resource('books', BookController::class);

// Borrowing management
Route::get('/borrowings', [BorrowingController::class, 'index'])
    ->name('borrowings.index');

Route::get('/borrow', [BorrowingController::class, 'create'])
    ->name('borrowings.create');

Route::post('/borrow', [BorrowingController::class, 'store'])
    ->name('borrowings.store');

Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
    ->name('borrowings.return');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookshelfController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;

// ===================================================
// TAMBAHKAN ROUTES INI KE DALAM FILE routes/web.php
// ===================================================

// Categories
Route::get('/categories/export-excel', [CategoryController::class, 'exportExcel'])->name('categories.exportExcel');
Route::get('/categories/export-pdf',   [CategoryController::class, 'exportPdf'])->name('categories.exportPdf');
Route::resource('categories', CategoryController::class);

// Bookshelves
Route::get('/bookshelves/export-excel', [BookshelfController::class, 'exportExcel'])->name('bookshelves.exportExcel');
Route::get('/bookshelves/export-pdf',   [BookshelfController::class, 'exportPdf'])->name('bookshelves.exportPdf');
Route::resource('bookshelves', BookshelfController::class);

// Books
Route::get('/books/export-excel', [BookController::class, 'exportExcel'])->name('books.exportExcel');
Route::get('/books/export-pdf',   [BookController::class, 'exportPdf'])->name('books.exportPdf');
Route::resource('books', BookController::class);

// Loans
Route::get('/loans/export-excel', [LoanController::class, 'exportExcel'])->name('loans.exportExcel');
Route::get('/loans/export-pdf',   [LoanController::class, 'exportPdf'])->name('loans.exportPdf');
Route::resource('loans', LoanController::class);

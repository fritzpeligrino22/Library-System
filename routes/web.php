<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReadingListController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('books.index');
})->name('home');

// ----- Guests only -----
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// ----- Any logged-in user -----
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // reading list
    Route::get('/reading-list', [ReadingListController::class, 'index'])->name('reading-list.index');
    Route::post('/books/{book}/save', [ReadingListController::class, 'toggle'])->name('reading-list.toggle');

    // ratings and reviews
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// ----- Librarian and admin -----
// These must come BEFORE the public books routes so /books/create
// is not mistaken for /books/{book}.
Route::middleware(['auth', 'staff'])->group(function () {
    Route::resource('books', BookController::class)
        ->only(['create', 'store', 'edit', 'update']);

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'edit', 'update']);
});

// ----- Admin only -----
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

// ----- Public catalog -----
Route::resource('books', BookController::class)->only(['index', 'show']);

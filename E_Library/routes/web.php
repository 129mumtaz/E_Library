<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [BookController::class, 'index'])->name('books.index');
Route::get('/catalog/{book}', [BookController::class, 'show'])->name('books.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Operations
    Route::post('/books/{book}/borrow', [UserController::class, 'borrowBook'])->name('books.borrow');
    Route::post('/books/{book}/wishlist', [UserController::class, 'toggleWishlist'])->name('books.wishlist');
    Route::post('/books/{book}/review', [UserController::class, 'submitReview'])->name('books.review');
    
    // User Dashboard Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::post('/borrowings/{borrowing}/return', [UserController::class, 'returnBook'])->name('borrowing.return');
    });

    // Admin Dashboard Routes
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('books', AdminController::class)->except(['show']); // Admin books CRUD
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->only(['index', 'store', 'destroy']);
        Route::patch('/borrowings/{borrowing}/approve', [AdminController::class, 'approveBorrowing'])->name('borrowings.approve');
    });
});

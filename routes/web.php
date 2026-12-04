<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;

// Home page
Route::inertia('/', 'welcome')->name('home');

// Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

// Books
Route::resource('books', BookController::class);

// Members
Route::get('/members', [MemberController::class, 'index'])
    ->name('members.index');

// Settings
require __DIR__.'/settings.php';

<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\WordOfDayController;

// Слово дня: страница + действия
Route::get('/comments', [WordOfDayController::class, 'index'])->name('word.day');

Route::middleware('auth')->group(function () {
    Route::post('/word-of-day/save',          [WordOfDayController::class, 'saveWord'])->name('word.save');
    Route::post('/word-of-day/comment',       [WordOfDayController::class, 'addComment'])->name('word.comment');
    Route::post('/word-of-day/rate',          [WordOfDayController::class, 'rate'])->name('word.rate');
    Route::post('/word-of-day/{word}/clear',  [WordOfDayController::class, 'clear'])->name('word.clear');
});

Route::get('/test/{slug}', [TestController::class, 'start'])->name('test.start');
Route::post('/test/{slug}', [TestController::class, 'submit'])->name('test.submit');

Route::get('/library', [PageController::class, 'library'])->name('library');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/test2', [PageController::class, 'test2'])->name('test2');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

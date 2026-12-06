<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\TestController;

Route::get('/test/{slug}', [TestController::class, 'start'])->name('test.start');
Route::post('/test/{slug}', [TestController::class, 'submit'])->name('test.submit');



Route::get('/test/{slug}', [TestController::class, 'start'])->name('test.start');
Route::post('/test/{slug}', [TestController::class, 'submit'])->name('test.submit');


Route::get('/comments', [CommentController::class, 'index'])->name('comments');
Route::post('/comments', [CommentController::class, 'store'])
    ->middleware('auth')->name('comments.store');
Route::post('/comments/clear', [CommentController::class, 'clear'])
    ->middleware('auth')->name('comments.clear');
Route::post('/comments/{comment}/rate', [CommentController::class, 'rate'])
    ->middleware('auth')->name('comments.rate');

    // routes/web.php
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

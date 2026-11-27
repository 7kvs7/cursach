<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;


Route::get('/register', [AuthController::class, 'showRegister']) ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showlogin']) ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [BasicController::class, 'index'])->name('main');

Route::get('/home', [BasicController::class, 'home'])->name('home');

Route::get('/about-us', [BasicController::class, 'about'])->name('about');

Route::get('/contact', [BasicController::class, 'contact'])->name('contact');

Route::get('/posts', [PostController::class, 'index'])->name('posts');

Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.one');

Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.one.edit');

Route::post('/contact', [BasicController::class, 'submit'])->name('contact.post');

Route::post('/posts', [PostController::class, 'index'])->name('posts');

Route::post('/posts/{id}/edit', [PostController::class, 'update'])->name('posts.edit');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/product/{product}', [BasicController::class, 'show'])->name('product.show');

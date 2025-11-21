<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

// Default route
Route::get('/', function () {
    return view('auth.login');
});

// Routes for posts
Route::get('/posts', [PostController::class, 'index'])->name('index');

// Routes for creating and storing posts
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');

// Routes for editing and updating posts
Route::get('/posts/{id}', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
// Auth routes with email verification
Auth::routes(['verify' => true]);
Route::get('/home', [PostController::class, 'index'])->name('home')
    ->middleware('verified');

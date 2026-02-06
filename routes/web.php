<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/posts', [AdminPostController::class, 'index'])
        ->name('admin.posts');

    Route::post('/posts/{post}/approve', [AdminPostController::class, 'approve'])
        ->name('admin.posts.approve');

    Route::post('/posts/{post}/reject', [AdminPostController::class, 'reject'])
        ->name('admin.posts.reject');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/feed', [PostController::class, 'feed'])->name('posts.feed');
    Route::get('/my-posts', [PostController::class, 'myPosts'])->name('posts.mine');

    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
});











Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

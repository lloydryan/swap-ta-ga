<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/posts', [AdminPostController::class, 'index'])
        ->name('admin.posts');

    Route::get('/admin/posts/pending', [AdminPostController::class, 'pending'])
        ->name('admin.posts.pending');

    Route::get('/admin/posts/approved', [AdminPostController::class, 'approved'])
        ->name('admin.posts.approved');

    Route::get('/admin/posts/rejected', [AdminPostController::class, 'rejected'])
        ->name('admin.posts.rejected');

    Route::post('/admin/posts/{post}/approve', [AdminPostController::class, 'approve'])
        ->name('admin.posts.approve');

    Route::post('/admin/posts/{post}/reject', [AdminPostController::class, 'reject'])
        ->name('admin.posts.reject');

    Route::post('/admin/posts/{post}/disapprove', [AdminPostController::class, 'disapprove'])
        ->name('admin.posts.disapprove');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/feed', [PostController::class, 'feed'])->name('posts.feed');
    Route::get('/my-posts', [PostController::class, 'myPosts'])->name('posts.mine');

    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // OFFERS (COMMENTS)
    Route::post('/posts/{post}/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::post('/offers/{comment}/accept', [OfferController::class, 'accept'])->name('offers.accept');
    Route::post('/offers/{comment}/decline', [OfferController::class, 'decline'])->name('offers.decline');

    // TRANSACTION
    Route::post('/transactions/{transaction}/proof', [TransactionController::class, 'submitProof'])
        ->name('transactions.proof');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user?->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('posts.feed');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/tag/{slug}', [ArticleController::class, 'tag'])->name('articles.tag');
Route::get('/cari', [ArticleController::class, 'search'])->name('articles.search');

// Comment routes with rate limiting
Route::post('/artikel/{article}/komentar', [CommentController::class, 'store'])
    ->name('comments.store')
    ->middleware('throttle:5,1'); // 5 comments per minute

// Static pages
Route::view('/tentang', 'pages.about')->name('about');
Route::view('/kontak', 'pages.contact')->name('contact');

// Authentication routes (from Breeze)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Articles Management
    Route::resource('articles', AdminArticleController::class);
    Route::post('articles/{article}/toggle-featured', [AdminArticleController::class, 'toggleFeatured'])
        ->name('articles.toggle-featured');
    Route::post('articles/{article}/toggle-breaking', [AdminArticleController::class, 'toggleBreaking'])
        ->name('articles.toggle-breaking');

    // Categories Management
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::post('categories/{category}/toggle-active', [AdminCategoryController::class, 'toggleActive'])
        ->name('categories.toggle-active');

    // Comments Moderation
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('comments/{comment}/approve', [AdminCommentController::class, 'approve'])
        ->name('comments.approve');
    Route::post('comments/{comment}/reject', [AdminCommentController::class, 'reject'])
        ->name('comments.reject');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])
        ->name('comments.destroy');
});

require __DIR__.'/auth.php';

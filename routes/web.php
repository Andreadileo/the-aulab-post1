<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\WorkRequestController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WriterController;

// --- Pagina pubblica ---
Route::get('/', [PublicController::class, 'home'])->name('home');

// --- Articoli pubblici ---
Route::get('/articles', [PostController::class, 'index'])->name('articles.index');
Route::middleware('auth')->group(function () {
    Route::get('/articles/create', [PostController::class, 'create'])->name('articles.create');
    Route::post('/articles', [PostController::class, 'store'])->name('articles.store');
    Route::get('/articles/{post:slug}/edit', [PostController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{post:slug}', [PostController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{post:slug}', [PostController::class, 'destroy'])->name('articles.destroy');
});

Route::get('/articles/{post:slug}', [PostController::class, 'show'])->name('articles.show');

// --- Filtri ---
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/authors/{user}', [PostController::class, 'byUser'])->whereNumber('user')->name('articles.by-author');

// (facoltativo) filtra per tag nella stessa pagina degli articoli

// --- Ricerca full-text ---
Route::get('/search', [SearchController::class, 'search'])->name('search');

// --- Lavora con noi ---
Route::get('/careers', [PublicController::class, 'careers'])->name('careers.index');
Route::post('/careers', [PublicController::class, 'careersSubmit'])->name('careers.submit');

// --- Writer ---
Route::middleware(['auth', 'writer'])->group(function () {
    Route::get('/writer/dashboard', [WriterController::class, 'dashboard'])->name('writer.dashboard');
});

// --- Revisor ---
Route::middleware(['auth', 'revisor'])->group(function () {
    Route::get('/revisor/dashboard', [RevisorController::class, 'dashboard'])->name('revisor.dashboard');
    Route::patch('/revisor/articles/{post:slug}/accept', [RevisorController::class, 'accept'])->name('revisor.articles.accept');
    Route::patch('/revisor/articles/{post:slug}/reject', [RevisorController::class, 'reject'])->name('revisor.articles.reject');
});

// --- Admin area ---
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('tags', AdminTagController::class)->except(['show']);

        Route::get('/work-requests', [WorkRequestController::class, 'index'])->name('work-requests.index');
        Route::patch('/work-requests/{workRequest}/approve', [WorkRequestController::class, 'approve'])->name('work-requests.approve');
        Route::patch('/work-requests/{workRequest}/reject', [WorkRequestController::class, 'reject'])->name('work-requests.reject');
    });

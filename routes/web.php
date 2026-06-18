<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\WebinarController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\PostController;

// Admin Routes
require __DIR__ . '/admin.php';

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/comics', [ComicController::class, 'index'])->name('comics.index');
Route::get('/comics/{slug}', [ComicController::class, 'show'])->name('comics.show');

Route::get('/webinars', [WebinarController::class, 'index'])->name('webinars.index');
Route::get('/webinars/{slug}', [WebinarController::class, 'show'])->name('webinars.show');

Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index'); // Optional: list approved stories

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');

use App\Http\Controllers\PageController;
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

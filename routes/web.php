<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\Category;

Route::get('/', function () {
    return view('components.layouts');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

//Route detail berita
Route::get('/news/{post:slug}', function (Post $post) {
    return view('news.show', compact('post'));
})->name('news.show');

// Route kategori
Route::get('/category/{category:slug}', function (Category $category) {
    return view('category.show', compact('category'));
})->name('category.show');

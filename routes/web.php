<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', \App\Livewire\Posts\PostsPage::class)->name('posts');
Route::get('/posts/create', \App\Livewire\Posts\PostsCreatePage::class)->name('posts.create');

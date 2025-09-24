<?php

use App\Livewire\User;
use App\Livewire\Counter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// web.php
Route::get('/user', User::class);
Route::get('/counter', Counter::class);
Route::get('/blog/create', App\Livewire\CreatePost::class)->name('blog.create');
Route::get('/blog/{id}/edit', App\Livewire\UpdatePost::class)->name('blog.edit');
Route::get('/blog/{id}/show', App\Livewire\ShowPost::class)->name('blog.show');
Route::get('/blog', App\Livewire\Blog::class)->name('blog.index');

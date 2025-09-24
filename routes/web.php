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
Route::get('/blog', App\Livewire\Blog::class);

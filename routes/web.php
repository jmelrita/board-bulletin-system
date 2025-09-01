<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to posts index
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Post resource routes
Route::resource('posts', PostController::class);

// Additional routes for file download and multiple delete
Route::get('posts/{post}/download', [PostController::class, 'downloadFile'])->name('posts.download');
Route::delete('posts-multiple', [PostController::class, 'destroyMultiple'])->name('posts.destroy-multiple');

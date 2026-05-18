<?php

use App\Http\Controllers\Frontend\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => 'My History Home')->name('home');
Route::get('/memories', [PostController::class, 'index'])->name('memories.index');
Route::get('/memories/{slug}', [PostController::class, 'show'])->name('memories.show');
Route::get('/u/{token}', [PostController::class, 'unlisted'])->name('memories.unlisted');
